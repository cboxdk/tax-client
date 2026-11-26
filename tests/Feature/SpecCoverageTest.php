<?php

declare(strict_types=1);

use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Http\HttpRequest;
use Cbox\TaxClient\Testing\FakeSleeper;
use Cbox\TaxClient\Testing\FakeTransport;
use Cbox\TaxClient\Tests\Support\Spec;

/**
 * One call per operation: the resource method a developer would use for it.
 *
 * @return array<string, Closure(CboxTax): mixed>
 */
function everyOperation(): array
{
    $line = ['id' => '1', 'amount' => '100.00'];
    $basket = ['seller' => 'sel_1', 'customer' => ['type' => 'consumer', 'address' => ['country' => 'DK']], 'currency' => 'DKK', 'lines' => [$line]];

    return [
        'getHealth' => fn (CboxTax $c) => $c->meta->health(),
        'getOpenApi' => fn (CboxTax $c) => $c->meta->openApi(),
        'listSellers' => fn (CboxTax $c) => $c->sellers->list(),
        'createSeller' => fn (CboxTax $c) => $c->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']),
        'getSeller' => fn (CboxTax $c) => $c->sellers->retrieve('sel_1'),
        'updateSeller' => fn (CboxTax $c) => $c->sellers->update('sel_1', ['name' => 'B']),
        'listRegistrations' => fn (CboxTax $c) => $c->registrations->list('sel_1'),
        'createRegistration' => fn (CboxTax $c) => $c->registrations->create('sel_1', ['country' => 'DK', 'scheme' => 'domestic']),
        'updateRegistration' => fn (CboxTax $c) => $c->registrations->update('reg_1', ['number' => 'DK123']),
        'deleteRegistration' => fn (CboxTax $c) => $c->registrations->delete('reg_1'),
        'createCalculation' => fn (CboxTax $c) => $c->calculations->create($basket),
        'getCalculation' => fn (CboxTax $c) => $c->calculations->retrieve('calc_1'),
        'finalizeCalculation' => fn (CboxTax $c) => $c->calculations->finalize('calc_1', ['reference' => 'INV-1']),
        'listTransactions' => fn (CboxTax $c) => $c->transactions->list(['seller' => 'sel_1']),
        'createTransaction' => fn (CboxTax $c) => $c->transactions->create([...$basket, 'reference' => 'INV-2']),
        'getTransactionByReference' => fn (CboxTax $c) => $c->transactions->retrieveByReference('INV-1'),
        'getTransaction' => fn (CboxTax $c) => $c->transactions->retrieve('txn_1'),
        'createReversal' => fn (CboxTax $c) => $c->transactions->reverse('txn_1'),
        'listReversals' => fn (CboxTax $c) => $c->transactions->listReversals('txn_1'),
        'listCustomers' => fn (CboxTax $c) => $c->customers->list(),
        'createCustomer' => fn (CboxTax $c) => $c->customers->create(['type' => 'business', 'address' => ['country' => 'DE']]),
        'getCustomer' => fn (CboxTax $c) => $c->customers->retrieve('cus_1'),
        'updateCustomer' => fn (CboxTax $c) => $c->customers->update('cus_1', ['name' => 'C']),
        'deleteCustomer' => fn (CboxTax $c) => $c->customers->delete('cus_1'),
        'listProducts' => fn (CboxTax $c) => $c->products->list(),
        'createProduct' => fn (CboxTax $c) => $c->products->create(['sku' => 'BOOK-1', 'name' => 'A book']),
        'getProduct' => fn (CboxTax $c) => $c->products->retrieve('txprd_1'),
        'updateProduct' => fn (CboxTax $c) => $c->products->update('txprd_1', ['name' => 'B']),
        'deleteProduct' => fn (CboxTax $c) => $c->products->delete('txprd_1'),
        'validateTaxId' => fn (CboxTax $c) => $c->taxIds->validate(['tax_id' => 'DK000000000']),
        'lookupCompany' => fn (CboxTax $c) => $c->taxIds->lookupCompany('DK000000000'),
        'listWebhookEndpoints' => fn (CboxTax $c) => $c->webhookEndpoints->list(),
        'createWebhookEndpoint' => fn (CboxTax $c) => $c->webhookEndpoints->create(['url' => 'https://example.com/hook', 'events' => ['*']]),
        'getWebhookEndpoint' => fn (CboxTax $c) => $c->webhookEndpoints->retrieve('txwhe_1'),
        'updateWebhookEndpoint' => fn (CboxTax $c) => $c->webhookEndpoints->update('txwhe_1', ['enabled' => false]),
        'deleteWebhookEndpoint' => fn (CboxTax $c) => $c->webhookEndpoints->delete('txwhe_1'),
        'listEvents' => fn (CboxTax $c) => $c->events->list(),
        'getEvent' => fn (CboxTax $c) => $c->events->retrieve('txevt_1'),
        'listAuditEvents' => fn (CboxTax $c) => $c->auditEvents->list(),
        'createImport' => fn (CboxTax $c) => $c->imports->create(['seller' => 'sel_1', 'contents' => "a\n"]),
        'getImport' => fn (CboxTax $c) => $c->imports->retrieve('tximp_1'),
        'createReport' => fn (CboxTax $c) => $c->reports->create(['type' => 'oss_summary', 'from' => '2026-07-01', 'to' => '2026-09-30']),
        'getReport' => fn (CboxTax $c) => $c->reports->retrieve('rpt_1'),
        'listMonitoring' => fn (CboxTax $c) => $c->monitoring->list(),
        'getMonitoring' => fn (CboxTax $c) => $c->monitoring->retrieve('EU', 'sel_1'),
        'listSellerObligations' => fn (CboxTax $c) => $c->monitoring->obligations('sel_1'),
        'listCategories' => fn (CboxTax $c) => $c->categories->list(),
        'listFacts' => fn (CboxTax $c) => $c->lookups->facts(['prefix' => 'margin.']),
        'listCoverage' => fn (CboxTax $c) => $c->lookups->coverage(),
        'getRegistrationRules' => fn (CboxTax $c) => $c->registrationRules->retrieve(['country' => 'GB']),
        'getRegistrationForm' => fn (CboxTax $c) => $c->registrationRules->form('domestic', ['country' => 'GB']),
        'getSellerRegistrationForm' => fn (CboxTax $c) => $c->registrationRules->sellerForm('sel_1', 'domestic', ['country' => 'GB']),
        'getRegisterLicence' => fn (CboxTax $c) => $c->registerLicence->retrieve(),
        'listRegisterLicenceReports' => fn (CboxTax $c) => $c->registerLicence->reports(['limit' => 3]),
        'createRegisterLicenceReport' => fn (CboxTax $c) => $c->registerLicence->report(['sellers' => 7, 'period' => '2026-10']),
    ];
}

function templateRegex(string $template): string
{
    return '#^'.preg_replace('/\\\\\{[^}]+\\\\\}/', '[^/]+', preg_quote($template, '#')).'$#';
}

it('reaches every operation in the spec through a resource method, and parses its response', function (): void {
    $spec = new Spec;
    $operations = $spec->operations();

    // A spec-shaped answer for whichever operation the request hits.
    $transport = (new FakeTransport)->fallback(function (HttpRequest $request) use ($spec, $operations) {
        $path = (string) parse_url($request->url, PHP_URL_PATH);
        foreach ($operations as $op) {
            if ($op['method'] === $request->method && preg_match(templateRegex($op['path']), $path) === 1) {
                return FakeTransport::json($op['status'], (array) $spec->example($op['response'] ?? []));
            }
        }

        return FakeTransport::error(404, 'not_found');
    });

    $client = new CboxTax(apiKey: 'sk_test_x', transport: $transport, sleeper: new FakeSleeper);
    $hits = [];

    foreach (everyOperation() as $id => $call) {
        $before = count($transport->requests());
        $call($client);
        $sent = array_slice($transport->requests(), $before);

        expect($sent)->toHaveCount(1);
        $request = $sent[0];
        $path = (string) parse_url($request->url, PHP_URL_PATH);
        $matched = array_values(array_filter($operations, fn (array $op): bool => $op['method'] === $request->method && preg_match(templateRegex($op['path']), $path) === 1));

        expect($matched)->toHaveCount(1, "{$id} hit {$request->method} {$path}, which is not one spec operation");
        expect($matched[0]['id'])->toBe($id);
        $hits[] = $request->method.' '.$matched[0]['path'];
    }

    $expected = array_map(fn (array $op): string => $op['method'].' '.$op['path'], $operations);
    sort($expected);
    sort($hits);

    expect($hits)->toBe($expected)
        ->and(array_keys(everyOperation()))->toEqualCanonicalizing(array_column($operations, 'id'));
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('has an Operation case for every operationId, and no other', function (): void {
    $ids = array_column((new Spec)->operations(), 'id');

    expect(array_map(static fn (Operation $o): string => $o->value, Operation::cases()))->toEqualCanonicalizing($ids);
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('sends the idempotency key only where the spec takes one', function (): void {
    foreach (Operation::cases() as $operation) {
        expect($operation->acceptsIdempotencyKey())->toBe($operation->method() !== 'GET', $operation->value);
    }
});
