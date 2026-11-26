<?php

declare(strict_types=1);

use Cbox\TaxClient\Exceptions\ServiceUnavailableException;
use Cbox\TaxClient\Generated\Enums\HealthStatus;
use Cbox\TaxClient\Http\HttpResponse;

/**
 * @return array<string, mixed>
 */
function healthBody(string $status): array
{
    return [
        'object' => 'health', 'status' => $status, 'release' => $status === 'ok' ? '2026.09.23-283' : null,
        'release_published_at' => null, 'engine' => 'laravel-tax 0.15.0', 'time' => '2026-09-23T10:00:00Z',
    ];
}

it('returns health when the server is ready', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, healthBody('ok'));

    $health = $client->meta->health();

    expect($health->status)->toBe(HealthStatus::Ok)
        ->and($health->release)->toBe('2026.09.23-283');
});

it('returns health, not an exception, on a 503 with the health body', function (): void {
    [$client, $transport, $sleeper] = fakeClient();
    $transport->pushJson(503, healthBody('unavailable'));

    $health = $client->meta->health();

    expect($health->status)->toBe(HealthStatus::Unavailable)
        ->and($health->meta?->status)->toBe(503)
        ->and($transport->requests())->toHaveCount(1)
        ->and($sleeper->sleeps)->toBe([]);
});

it('still throws on a 503 that is not a health body', function (): void {
    [$client, $transport] = fakeClient(maxRetries: 0);
    $transport->push(new HttpResponse(503, [], 'upstream down'));

    $client->meta->health();
})->throws(ServiceUnavailableException::class);

it('returns the OpenAPI document as an array', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, ['openapi' => '3.1.0', 'info' => ['title' => 'Cbox Tax API']]);

    expect($client->meta->openApi()['openapi'])->toBe('3.1.0');
});
