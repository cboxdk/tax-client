<?php

declare(strict_types=1);

use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\ClientOptions;
use Cbox\TaxClient\Generated\Enums\Environment;
use Cbox\TaxClient\Generated\Enums\EuThreshold;
use Cbox\TaxClient\Generated\Enums\EventType;
use Cbox\TaxClient\Generated\Models\Seller;
use Cbox\TaxClient\Generated\Spec;
use Cbox\TaxClient\RequestOptions;

it('authenticates with the API key as a bearer token', function (): void {
    [$client, $transport] = fakeClient(apiKey: 'sk_test_123');
    $transport->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    $request = $transport->lastRequest();
    expect($request->method)->toBe('GET')
        ->and($request->url)->toBe('https://api.test/v1/sellers/sel_1')
        ->and($request->header('Authorization'))->toBe('Bearer sk_test_123')
        ->and($request->header('Accept'))->toBe('application/json')
        ->and($request->header('Cboxtax-Version'))->toBe(Spec::API_VERSION)
        ->and($request->header('User-Agent'))->toStartWith('cbox-tax-php/')
        ->and($request->header('Cboxtax-Environment'))->toBeNull();
});

it('sends Cboxtax-Environment when an environment is set', function (): void {
    [$client, $transport] = fakeClient(apiKey: 'eyJ.token', environment: Environment::Test);
    $transport->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1');

    expect($transport->lastRequest()->header('Cboxtax-Environment'))->toBe('test')
        ->and($transport->lastRequest()->header('Authorization'))->toBe('Bearer eyJ.token');
});

it('rejects an environment other than test or live', function (): void {
    new ClientOptions(apiKey: 'sk_test_x', environment: 'staging');
})->throws(InvalidArgumentException::class, 'environment must be "test" or "live"');

it('rejects an empty API key', function (): void {
    new CboxTax(apiKey: ' ');
})->throws(InvalidArgumentException::class);

it('sends a JSON body, enums as their values, and parses the typed model', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(201, sellerBody('sel_9'), ['Request-Id' => 'req_abc', 'Cboxtax-Version' => '2026-09-23']);

    $seller = $client->sellers->create([
        'name' => 'Nordic Books ApS',
        'country' => 'DK',
        'default_currency' => 'DKK',
        'eu_threshold' => EuThreshold::Below,
    ]);

    expect($seller)->toBeInstanceOf(Seller::class)
        ->and($seller->id)->toBe('sel_9')
        ->and($seller->euThreshold)->toBe(EuThreshold::Unknown)
        ->and($seller->meta?->requestId)->toBe('req_abc')
        ->and($seller->meta?->status)->toBe(201)
        ->and($seller->meta?->apiVersion)->toBe('2026-09-23')
        ->and($transport->lastRequest()->header('Content-Type'))->toBe('application/json')
        ->and($transport->lastRequest()->json())->toBe([
            'name' => 'Nordic Books ApS',
            'country' => 'DK',
            'default_currency' => 'DKK',
            'eu_threshold' => 'below',
        ]);
});

it('encodes path parameters and query strings', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, sellerBody())
        ->pushJson(200, listBody([], false, '/v1/events'));

    $client->sellers->retrieve('sel/../x');
    $client->events->list(['type' => EventType::TransactionCreated, 'limit' => 5]);

    [$first, $second] = $transport->requests();
    expect($first->target())->toBe('/v1/sellers/sel%2F..%2Fx')
        ->and($second->target())->toBe('/v1/events?type=transaction.created&limit=5');
});

it('refuses an empty path parameter instead of calling the list endpoint', function (): void {
    [$client] = fakeClient();

    $client->sellers->retrieve('');
})->throws(InvalidArgumentException::class, 'getSeller needs a non-empty "seller"');

it('lets per-request options override headers and timeout', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, sellerBody());

    $client->sellers->retrieve('sel_1', new RequestOptions(timeout: 5.0, headers: ['X-Trace' => 'abc', 'cboxtax-version' => '2026-01-01']));

    $request = $transport->lastRequest();
    expect($request->timeout)->toBe(5.0)
        ->and($request->header('X-Trace'))->toBe('abc')
        ->and($request->header('Cboxtax-Version'))->toBe('2026-01-01');
});

it('sends an empty JSON object, not a list, for a write with no fields', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(201, [
        'id' => 'txrev_1', 'object' => 'reversal', 'livemode' => false, 'transaction' => 'txn_1',
        'reference' => null, 'reason' => null, 'currency' => 'DKK',
        'totals' => ['net' => '-100.00', 'tax' => '-25.00', 'gross' => '-125.00'],
        'lines' => [], 'metadata' => [], 'created_at' => '2026-09-23T10:00:00Z',
    ]);

    $reversal = $client->transactions->reverse('txn_1');

    expect($transport->lastRequest()->body)->toBe('{}')
        ->and($reversal->totals->gross)->toBe('-125.00');
});
