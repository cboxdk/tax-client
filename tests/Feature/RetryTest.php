<?php

declare(strict_types=1);

use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\Exceptions\ApiException;
use Cbox\TaxClient\Exceptions\ConnectionException;
use Cbox\TaxClient\Exceptions\IdempotencyException;
use Cbox\TaxClient\Exceptions\InvalidRequestException;
use Cbox\TaxClient\Exceptions\RefusedException;
use Cbox\TaxClient\Exceptions\ServiceUnavailableException;
use Cbox\TaxClient\Generated\Models\Seller;
use Cbox\TaxClient\Http\HttpResponse;
use Cbox\TaxClient\Http\Requestor;
use Cbox\TaxClient\RequestOptions;

$create = static fn (CboxTax $client): Seller => $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);

it('retries a GET after a connection failure', function (): void {
    [$client, $transport, $sleeper] = fakeClient();
    $transport->pushConnectionError()->pushJson(200, sellerBody());

    expect($client->sellers->retrieve('sel_1')->id)->toBe('sel_1')
        ->and($transport->requests())->toHaveCount(2)
        ->and($sleeper->sleeps)->toHaveCount(1);
});

it('gives up after maxRetries and throws the last error', function (): void {
    [$client, $transport, $sleeper] = fakeClient(maxRetries: 2);
    $transport->pushConnectionError()->pushConnectionError()->pushConnectionError('still down');

    expect(fn () => $client->sellers->retrieve('sel_1'))->toThrow(ConnectionException::class, 'still down')
        ->and($transport->requests())->toHaveCount(3)
        ->and($sleeper->sleeps)->toHaveCount(2);
});

it('honors Retry-After on a 429', function () use ($create): void {
    [$client, $transport, $sleeper] = fakeClient();
    $transport->pushError(429, 'rate_limited', extra: ['retry_after' => 7], headers: ['Retry-After' => '3'])
        ->pushJson(201, sellerBody());

    $create($client);

    expect($sleeper->sleeps)->toBe([3.0]);
});

it('falls back to error.retry_after, and caps a long Retry-After', function (): void {
    [$client, $transport, $sleeper] = fakeClient();
    $transport->pushError(429, 'rate_limited', extra: ['retry_after' => 2])
        ->pushError(429, 'rate_limited', headers: ['Retry-After' => '3600'])
        ->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    expect($sleeper->sleeps)->toBe([2.0, (float) Requestor::RETRY_AFTER_CAP]);
});

it('retries a 409 idempotency_in_progress', function () use ($create): void {
    [$client, $transport] = fakeClient();
    $transport->pushError(409, 'idempotency_in_progress')->pushJson(201, sellerBody());

    expect($create($client)->id)->toBe('sel_1')
        ->and($transport->requests())->toHaveCount(2);
});

it('retries a 500 and a 503 source_unavailable', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushError(500, 'api_error')->pushError(503, 'source_unavailable')->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    expect($transport->requests())->toHaveCount(3);
});

it('retries a 502 from a proxy that is not JSON', function (): void {
    [$client, $transport] = fakeClient();
    $transport->push(new HttpResponse(502, ['Content-Type' => 'text/html'], '<html>Bad gateway</html>'))
        ->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    expect($transport->requests())->toHaveCount(2);
});

it('does not retry what the same request would get again', function (int $status, string $type, string $class) use ($create): void {
    [$client, $transport, $sleeper] = fakeClient();
    $transport->pushError($status, $type);

    expect(fn () => $create($client))->toThrow($class)
        ->and($transport->requests())->toHaveCount(1)
        ->and($sleeper->sleeps)->toBe([]);
})->with([
    'invalid_request' => [400, 'invalid_request', InvalidRequestException::class],
    'refused' => [422, 'refused', RefusedException::class],
    'idempotency_conflict' => [409, 'idempotency_conflict', IdempotencyException::class],
    'service_misconfigured' => [503, 'service_misconfigured', ServiceUnavailableException::class],
]);

it('does not retry a write that carries no idempotency key', function () use ($create): void {
    [$client, $transport] = fakeClient(autoIdempotencyKeys: false);
    $transport->pushError(500, 'api_error');

    expect(fn () => $create($client))->toThrow(ApiException::class)
        ->and($transport->requests())->toHaveCount(1);
});

it('does not retry a keyless write after a connection failure either', function () use ($create): void {
    [$client, $transport] = fakeClient(autoIdempotencyKeys: false);
    $transport->pushConnectionError();

    expect(fn () => $create($client))->toThrow(ConnectionException::class)
        ->and($transport->requests())->toHaveCount(1);
});

it('retries a write with a caller key even when automatic keys are off', function (): void {
    [$client, $transport] = fakeClient(autoIdempotencyKeys: false);
    $transport->pushError(500, 'api_error')->pushJson(201, sellerBody());

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK'], new RequestOptions(idempotencyKey: 'k1'));

    expect($transport->requests())->toHaveCount(2);
});

it('backs off exponentially with jitter, capped', function (): void {
    [$client, $transport, $sleeper] = fakeClient(maxRetries: 6);
    for ($i = 0; $i < 6; $i++) {
        $transport->pushError(500, 'api_error');
    }
    $transport->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    $expected = [0.5, 1.0, 2.0, 4.0, 8.0, 8.0];
    expect($sleeper->sleeps)->toHaveCount(6);
    foreach ($sleeper->sleeps as $i => $delay) {
        expect($delay)->toBeGreaterThanOrEqual($expected[$i] / 2)->toBeLessThanOrEqual($expected[$i]);
    }
});

it('honors a per-request retry budget', function (): void {
    [$client, $transport] = fakeClient(maxRetries: 5);
    $transport->pushError(500, 'api_error')->pushError(500, 'api_error');

    expect(fn () => $client->sellers->retrieve('sel_1', new RequestOptions(maxRetries: 1)))->toThrow(ApiException::class)
        ->and($transport->requests())->toHaveCount(2);
});
