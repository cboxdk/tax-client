<?php

declare(strict_types=1);

use Cbox\TaxClient\Generated\Models\Seller;
use Cbox\TaxClient\Pagination\Page;

it('returns one typed page', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, listBody([sellerBody('sel_3'), sellerBody('sel_2')], true), ['Request-Id' => 'req_page']);

    $page = $client->sellers->list(['limit' => 2]);

    expect($page)->toBeInstanceOf(Page::class)
        ->and($page->hasMore)->toBeTrue()
        ->and($page->url)->toBe('/v1/sellers')
        ->and($page->requestId())->toBe('req_page')
        ->and($page)->toHaveCount(2)
        ->and($page->data[0])->toBeInstanceOf(Seller::class)
        ->and($page->last()?->id)->toBe('sel_2')
        ->and($transport->lastRequest()->target())->toBe('/v1/sellers?limit=2');
});

it('walks every page with starting_after = the last id', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, listBody([sellerBody('sel_5'), sellerBody('sel_4')], true))
        ->pushJson(200, listBody([sellerBody('sel_3'), sellerBody('sel_2')], true))
        ->pushJson(200, listBody([sellerBody('sel_1')], false));

    $ids = [];
    foreach ($client->sellers->all(['limit' => 2]) as $seller) {
        $ids[] = $seller->id;
    }

    expect($ids)->toBe(['sel_5', 'sel_4', 'sel_3', 'sel_2', 'sel_1'])
        ->and(array_map(static fn ($r): string => $r->target(), $transport->requests()))->toBe([
            '/v1/sellers?limit=2',
            '/v1/sellers?limit=2&starting_after=sel_4',
            '/v1/sellers?limit=2&starting_after=sel_2',
        ]);
});

it('fetches pages lazily', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, listBody([sellerBody('sel_2')], true))
        ->pushJson(200, listBody([sellerBody('sel_1')], false));

    foreach ($client->sellers->all() as $seller) {
        break;
    }

    expect($transport->requests())->toHaveCount(1);
});

it('pages a nested list, keeping its path parameter', function (): void {
    [$client, $transport] = fakeClient();
    $reversal = static fn (string $id): array => [
        'id' => $id, 'object' => 'reversal', 'livemode' => false, 'transaction' => 'txn_1',
        'reference' => null, 'reason' => null, 'currency' => 'EUR',
        'totals' => ['net' => '-1.00', 'tax' => '0.00', 'gross' => '-1.00'],
        'lines' => [], 'metadata' => [], 'created_at' => '2026-09-23T10:00:00Z',
    ];
    $transport->pushJson(200, listBody([$reversal('txrev_2')], true))
        ->pushJson(200, listBody([$reversal('txrev_1')], false));

    $ids = [];
    foreach ($client->transactions->allReversals('txn_1') as $item) {
        $ids[] = $item->id;
    }

    expect($ids)->toBe(['txrev_2', 'txrev_1'])
        ->and($transport->lastRequest()->target())->toBe('/v1/transactions/txn_1/reversals?starting_after=txrev_2');
});

it('stops on an empty page even if has_more is set', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, listBody([], true));

    expect(iterator_to_array($client->sellers->all()))->toBe([])
        ->and($transport->requests())->toHaveCount(1);
});
