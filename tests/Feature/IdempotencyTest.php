<?php

declare(strict_types=1);

use Cbox\TaxClient\Http\HttpRequest;
use Cbox\TaxClient\RequestOptions;

const UUID_V4 = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

it('generates a UUID v4 Idempotency-Key for POST, PATCH and DELETE', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(201, sellerBody())
        ->pushJson(200, sellerBody())
        ->pushJson(200, ['id' => 'cus_1', 'object' => 'customer', 'deleted' => true]);

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);
    $client->sellers->update('sel_1', ['name' => 'B']);
    $client->customers->delete('cus_1');

    $keys = array_map(static fn (HttpRequest $r): ?string => $r->header('Idempotency-Key'), $transport->requests());

    expect($keys)->each->toMatch(UUID_V4)
        ->and(array_unique($keys))->toHaveCount(3);
});

it('sends no Idempotency-Key on a GET', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1', new RequestOptions(idempotencyKey: 'ignored'));

    expect($transport->lastRequest()->header('Idempotency-Key'))->toBeNull();
});

it('uses the caller\'s key over a generated one', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(201, sellerBody());

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK'], new RequestOptions(idempotencyKey: 'order-42'));

    expect($transport->lastRequest()->header('Idempotency-Key'))->toBe('order-42');
});

it('takes a key passed as a header, in any case', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(201, sellerBody());

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK'], new RequestOptions(headers: ['idempotency-key' => 'hdr-1']));

    expect($transport->lastRequest()->header('Idempotency-Key'))->toBe('hdr-1')
        ->and(array_filter(array_keys($transport->lastRequest()->headers), static fn (string $name): bool => strcasecmp($name, 'Idempotency-Key') === 0))->toHaveCount(1);
});

it('sends no key when automatic keys are off and none is given', function (): void {
    [$client, $transport] = fakeClient(autoIdempotencyKeys: false);
    $transport->pushJson(201, sellerBody());

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);

    expect($transport->lastRequest()->header('Idempotency-Key'))->toBeNull();
});

it('sends the same key and the same body on every retry', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushConnectionError()
        ->pushError(500, 'api_error')
        ->pushJson(201, sellerBody());

    $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);

    $requests = $transport->requests();
    expect($requests)->toHaveCount(3)
        ->and(array_unique(array_map(static fn (HttpRequest $r): ?string => $r->header('Idempotency-Key'), $requests)))->toHaveCount(1)
        ->and(array_unique(array_map(static fn (HttpRequest $r): string => $r->body, $requests)))->toHaveCount(1);
});
