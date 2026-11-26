<?php

declare(strict_types=1);

use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\Generated\Enums\Environment;
use Cbox\TaxClient\Testing\FakeSleeper;
use Cbox\TaxClient\Testing\FakeTransport;

/**
 * A client wired to a fake transport and a sleeper that never sleeps.
 *
 * @return array{0: CboxTax, 1: FakeTransport, 2: FakeSleeper}
 */
function fakeClient(string $apiKey = 'sk_test_abc', ?Environment $environment = null, int $maxRetries = 2, bool $autoIdempotencyKeys = true): array
{
    $transport = new FakeTransport;
    $sleeper = new FakeSleeper;

    $client = new CboxTax(
        apiKey: $apiKey,
        environment: $environment,
        baseUrl: 'https://api.test',
        maxRetries: $maxRetries,
        transport: $transport,
        autoIdempotencyKeys: $autoIdempotencyKeys,
        sleeper: $sleeper,
    );

    return [$client, $transport, $sleeper];
}

/**
 * @return array<string, mixed>
 */
function sellerBody(string $id = 'sel_1'): array
{
    return [
        'id' => $id,
        'object' => 'seller',
        'livemode' => false,
        'name' => 'Nordic Books ApS',
        'country' => 'DK',
        'tax_id' => null,
        'default_currency' => 'DKK',
        'tax_behavior' => 'exclusive',
        'eu_threshold' => 'unknown',
        'ship_from' => [],
        'presence' => [],
        'metadata' => [],
        'created_at' => '2026-09-23T10:00:00Z',
        'updated_at' => '2026-09-23T10:00:00Z',
    ];
}

/**
 * @param  list<mixed>  $data
 * @return array<string, mixed>
 */
function listBody(array $data, bool $hasMore, string $url = '/v1/sellers'): array
{
    return ['object' => 'list', 'url' => $url, 'has_more' => $hasMore, 'data' => $data];
}
