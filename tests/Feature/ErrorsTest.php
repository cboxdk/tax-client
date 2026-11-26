<?php

declare(strict_types=1);

use Cbox\TaxClient\Exceptions\ApiException;
use Cbox\TaxClient\Exceptions\AuthenticationException;
use Cbox\TaxClient\Exceptions\CboxTaxException;
use Cbox\TaxClient\Exceptions\IdempotencyException;
use Cbox\TaxClient\Exceptions\InvalidRequestException;
use Cbox\TaxClient\Exceptions\NotFoundException;
use Cbox\TaxClient\Exceptions\PermissionException;
use Cbox\TaxClient\Exceptions\PlanLimitException;
use Cbox\TaxClient\Exceptions\RateLimitException;
use Cbox\TaxClient\Exceptions\ReferenceConflictException;
use Cbox\TaxClient\Exceptions\RefusedException;
use Cbox\TaxClient\Exceptions\ServiceUnavailableException;
use Cbox\TaxClient\Exceptions\TaxIdUnverifiedException;
use Cbox\TaxClient\Exceptions\UnexpectedResponseException;
use Cbox\TaxClient\Generated\Enums\ErrorType;
use Cbox\TaxClient\Http\HttpResponse;
use Cbox\TaxClient\Tests\Support\Spec;

function thrownBy(Closure $call): CboxTaxException
{
    try {
        $call();
    } catch (CboxTaxException $e) {
        return $e;
    }

    throw new LogicException('Nothing was thrown.');
}

it('maps every error type to its exception', function (string $type, int $status, string $class): void {
    [$client, $transport] = fakeClient(maxRetries: 0);
    $transport->pushError($status, $type, 'It went wrong.', headers: ['Request-Id' => 'req_hdr']);

    $e = thrownBy(fn () => $client->calculations->retrieve('calc_1'));

    expect(is_a($e, $class))->toBeTrue($e::class.' is not a '.$class)
        ->and($e->type)->toBe($type)
        ->and($e->errorType())->toBe(ErrorType::from($type))
        ->and($e->httpStatus)->toBe($status)
        ->and($e->detail)->toBe('It went wrong.')
        ->and($e->getMessage())->toBe('It went wrong.')
        ->and($e->docs)->toBe('https://docs.cboxtax.com/guides/errors#'.$type)
        ->and($e->requestId)->toStartWith('req_');
})->with([
    ['invalid_request', 400, InvalidRequestException::class],
    ['authentication_required', 401, AuthenticationException::class],
    ['invalid_api_key', 401, AuthenticationException::class],
    ['invalid_token', 401, AuthenticationException::class],
    ['plan_limit_reached', 402, PlanLimitException::class],
    ['insufficient_scope', 403, PermissionException::class],
    ['no_organization', 403, PermissionException::class],
    ['not_found', 404, NotFoundException::class],
    ['method_not_allowed', 405, InvalidRequestException::class],
    ['idempotency_conflict', 409, IdempotencyException::class],
    ['idempotency_in_progress', 409, IdempotencyException::class],
    ['reference_conflict', 409, ReferenceConflictException::class],
    ['refused', 422, RefusedException::class],
    ['rate_limited', 429, RateLimitException::class],
    ['tax_id_unverified', 503, TaxIdUnverifiedException::class],
    ['source_unavailable', 503, ServiceUnavailableException::class],
    ['service_misconfigured', 503, ServiceUnavailableException::class],
    ['api_error', 500, ApiException::class],
]);

it('covers every error type the spec declares', function (): void {
    $declared = (new Spec)->at('/components/schemas/Error/properties/error/properties/type/enum');

    expect(array_map(static fn (ErrorType $t): string => $t->value, ErrorType::cases()))->toBe($declared);
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('exposes a refusal\'s reason, remedy and param', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushError(422, 'refused', 'A US address needs a state.', [
        'param' => 'customer.address.subdivision',
        'reason' => 'subdivision_required',
        'remedy' => 'Send the customer\'s state as customer.address.subdivision.',
        'caller_can_close' => true,
    ], ['Request-Id' => 'req_refused']);

    $e = thrownBy(fn () => $client->calculations->create([
        'seller' => 'sel_1', 'customer' => ['type' => 'consumer', 'address' => ['country' => 'US']],
        'currency' => 'USD', 'lines' => [['id' => '1', 'amount' => '10.00']],
    ]));

    $e = $e instanceof RefusedException ? $e : throw new LogicException('Not a refusal.');

    expect($e->reason)->toBe('subdivision_required')
        ->and($e->remedy)->toBe('Send the customer\'s state as customer.address.subdivision.')
        ->and($e->callerCanClose)->toBeTrue()
        ->and($e->param)->toBe('customer.address.subdivision')
        ->and($e->requestId)->toStartWith('req_')
        ->and($e->raw()['reason'])->toBe('subdivision_required');
});

it('exposes the type-specific fields', function (): void {
    [$client, $transport] = fakeClient(maxRetries: 0);
    $transport->pushError(403, 'insufficient_scope', extra: ['required_scope' => 'transactions:write'])
        ->pushError(429, 'rate_limited', extra: ['retry_after' => 9])
        ->pushError(503, 'tax_id_unverified', extra: ['source' => 'vies'])
        ->pushError(409, 'reference_conflict', extra: ['transaction' => 'txn_1'])
        ->pushError(402, 'plan_limit_reached', extra: ['meter' => 'calculations']);

    $scope = thrownBy(fn () => $client->sellers->retrieve('sel_1'));
    $rate = thrownBy(fn () => $client->sellers->retrieve('sel_1'));
    $taxId = thrownBy(fn () => $client->taxIds->validate(['tax_id' => 'DK12345678']));
    $conflict = thrownBy(fn () => $client->calculations->finalize('calc_1', ['reference' => 'INV-1']));
    $plan = thrownBy(fn () => $client->sellers->retrieve('sel_1'));

    expect($scope instanceof PermissionException ? $scope->requiredScope : null)->toBe('transactions:write')
        ->and($rate instanceof RateLimitException ? $rate->retryAfter : null)->toBe(9)
        ->and($taxId instanceof TaxIdUnverifiedException ? $taxId->source : null)->toBe('vies')
        ->and($conflict instanceof ReferenceConflictException ? $conflict->transaction : null)->toBe('txn_1')
        ->and($plan instanceof PlanLimitException ? $plan->meter : null)->toBe('calculations');
});

it('maps an unknown type by status and keeps the type', function (): void {
    [$client, $transport] = fakeClient(maxRetries: 0);
    $transport->pushError(404, 'gone_fishing')->pushError(418, 'teapot');

    $notFound = thrownBy(fn () => $client->sellers->retrieve('sel_1'));
    $teapot = thrownBy(fn () => $client->sellers->retrieve('sel_1'));

    expect($notFound)->toBeInstanceOf(NotFoundException::class)
        ->and($notFound->type)->toBe('gone_fishing')
        ->and($notFound->errorType())->toBeNull()
        ->and($teapot::class)->toBe(CboxTaxException::class)
        ->and($teapot->httpStatus)->toBe(418);
});

it('types a non-JSON error body by status, with the Request-Id header', function (): void {
    [$client, $transport] = fakeClient(maxRetries: 0);
    $transport->push(new HttpResponse(502, ['Request-Id' => 'req_proxy'], '<html>Bad gateway</html>'));

    $e = thrownBy(fn () => $client->sellers->retrieve('sel_1'));

    expect($e)->toBeInstanceOf(ApiException::class)
        ->and($e->httpStatus)->toBe(502)
        ->and($e->type)->toBe('api_error')
        ->and($e->requestId)->toBe('req_proxy')
        ->and($e->detail)->toContain('HTTP 502');
});

it('reports a success body that breaks the spec, with the path', function (): void {
    [$client, $transport] = fakeClient();
    $transport->pushJson(200, ['id' => 'sel_1'] + ['object' => 'seller', 'livemode' => 'no']);

    expect(fn () => $client->sellers->retrieve('sel_1'))
        ->toThrow(UnexpectedResponseException::class, 'Seller.livemode: expected a boolean, got string.');
});

it('reports a success body that is not JSON', function (): void {
    [$client, $transport] = fakeClient();
    $transport->push(new HttpResponse(200, [], 'OK'));

    expect(fn () => $client->sellers->retrieve('sel_1'))->toThrow(UnexpectedResponseException::class, 'not a JSON object');
});
