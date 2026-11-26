<?php

declare(strict_types=1);

use Cbox\TaxClient\Exceptions\UnexpectedResponseException;
use Cbox\TaxClient\Generated\Enums\CalculationLineTreatment;
use Cbox\TaxClient\Generated\Enums\EuThreshold;
use Cbox\TaxClient\Generated\Models\Calculation;
use Cbox\TaxClient\Generated\Models\CalculationLine;
use Cbox\TaxClient\Generated\Models\ImportedLine;
use Cbox\TaxClient\Generated\Models\Seller;
use Cbox\TaxClient\Generated\Models\Transaction;
use Cbox\TaxClient\Tests\Support\Spec;

it('round-trips every generated model through its spec example', function (): void {
    $spec = new Spec;
    $models = glob(dirname(__DIR__, 2).'/src/Generated/Models/*.php') ?: [];
    $checked = 0;

    foreach ($models as $file) {
        $name = basename($file, '.php');
        $schema = $spec->schema($name);

        if ($schema === []) {
            continue; // inline objects are covered through their parents
        }

        $example = $spec->example($schema);
        $fromArray = ['Cbox\\TaxClient\\Generated\\Models\\'.$name, 'fromArray'];
        $model = is_callable($fromArray) ? $fromArray(is_array($example) ? $example : []) : null;

        expect(is_object($model) && method_exists($model, 'toArray') ? $model->toArray() : null)->toEqual($example, $name);
        $checked++;
    }

    expect($checked)->toBeGreaterThan(20);
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('reads an enum value it does not know as a plain string', function (): void {
    $seller = Seller::fromArray([...sellerBody(), 'eu_threshold' => 'somewhere_new']);

    expect($seller->euThreshold)->toBe('somewhere_new')
        ->and($seller->toArray()['eu_threshold'])->toBe('somewhere_new');

    $known = Seller::fromArray(sellerBody());
    expect($known->euThreshold)->toBe(EuThreshold::Unknown);
});

it('keeps fields it does not know in raw and in toArray()', function (): void {
    $seller = Seller::fromArray([...sellerBody(), 'brand_new_field' => ['x' => 1]]);

    expect($seller->raw['brand_new_field'])->toBe(['x' => 1])
        ->and($seller->toArray()['brand_new_field'])->toBe(['x' => 1]);
});

it('tells an imported line from a calculated one', function (): void {
    $spec = new Spec;
    $transaction = $spec->example($spec->schema('Transaction'));
    $transaction = Spec::set(is_array($transaction) ? $transaction : [], ['lines', 1], $spec->example($spec->schema('ImportedLine')));

    $model = Transaction::fromArray($transaction);

    expect($model->lines[0])->toBeInstanceOf(CalculationLine::class)
        ->and($model->lines[1])->toBeInstanceOf(ImportedLine::class)
        ->and($model->lines[1]->treatment)->toBe('imported');

    $first = $model->lines[0];
    expect($first instanceof CalculationLine ? $first->treatment : null)->toBe(CalculationLineTreatment::Standard);
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('keeps amounts and rates as strings', function (): void {
    $spec = new Spec;
    $example = $spec->example($spec->schema('Calculation'));
    $calculation = Calculation::fromArray(is_array($example) ? $example : []);

    expect($calculation->totals->gross)->toBeString()
        ->and($calculation->lines[0]->rate)->toBeString()
        ->and($calculation->lines[0]->breakdown[0]->rate)->toBeString();
})->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('reads a missing nullable field as null', function (): void {
    $body = sellerBody();
    unset($body['tax_id']);

    expect(Seller::fromArray($body)->taxId)->toBeNull();
});

it('names the path of a field that breaks the spec', function (): void {
    $spec = new Spec;
    $example = $spec->example($spec->schema('Calculation'));
    $example = Spec::set(is_array($example) ? $example : [], ['lines', 0, 'gross'], 100.0);

    Calculation::fromArray($example);
})->throws(UnexpectedResponseException::class, 'Calculation.lines[0].gross: expected a string, got float.')
    ->skip(fn (): bool => Spec::path() === null, 'The OpenAPI spec is not in this checkout.');

it('fails on a required field that is missing', function (): void {
    $body = sellerBody();
    unset($body['name']);

    Seller::fromArray($body);
})->throws(UnexpectedResponseException::class, 'Seller.name: required field is missing.');
