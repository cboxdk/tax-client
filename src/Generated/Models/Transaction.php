<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\Pricing;
use Cbox\TaxClient\Generated\Enums\Rounding;
use Cbox\TaxClient\Generated\Enums\TransactionSource;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Transaction` by bin/generate.php; do not edit.
 */
readonly class Transaction
{
    /**
     * @param  TransactionSource|string  $source  How it came to be recorded: finalized through the API, imported from a file, or read from a connected Stripe account. New sources can be added.
     * @param  list<Warning>  $warnings
     * @param  list<CalculationLine|ImportedLine>  $lines
     * @param  ?string  $release  Null for imported history, which was not calculated here.
     * @param  Totals  $reversed  What has been reversed so far, negative.
     * @param  array<string>  $metadata
     * @param  ?TransactionTaxInLocalCurrency  $taxInLocalCurrency  As on the calculation. Absent on imported history.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $reference,
        public ?string $calculation,
        public TransactionSource|string $source,
        public string $seller,
        public string $currency,
        public Pricing|string $pricing,
        public string $date,
        public Rounding|string $rounding,
        public bool $marketplace,
        public CalculationCustomer $customer,
        public ?TaxIdCheck $customerTaxId,
        public array $warnings,
        public Totals $totals,
        public array $lines,
        public ?string $release,
        public ?string $engine,
        public Totals $reversed,
        public array $metadata,
        public string $createdAt,
        public ?TransactionTaxInLocalCurrency $taxInLocalCurrency = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Transaction'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->string('id'),
            object: $r->string('object'),
            livemode: $r->bool('livemode'),
            reference: $r->string('reference'),
            calculation: $r->nullableString('calculation'),
            source: $r->enum('source', TransactionSource::class),
            seller: $r->string('seller'),
            currency: $r->string('currency'),
            pricing: $r->enum('pricing', Pricing::class),
            date: $r->string('date'),
            rounding: $r->enum('rounding', Rounding::class),
            marketplace: $r->bool('marketplace'),
            customer: $r->object('customer', CalculationCustomer::fromReader(...)),
            customerTaxId: $r->nullableObject('customer_tax_id', TaxIdCheck::fromReader(...)),
            warnings: $r->list('warnings', Warning::fromReader(...)),
            totals: $r->object('totals', Totals::fromReader(...)),
            lines: $r->list('lines', static fn (Reader $v): CalculationLine|ImportedLine => $v->peek('treatment') === 'imported' ? ImportedLine::fromReader($v) : CalculationLine::fromReader($v)),
            release: $r->nullableString('release'),
            engine: $r->nullableString('engine'),
            reversed: $r->object('reversed', Totals::fromReader(...)),
            metadata: $r->stringMap('metadata'),
            createdAt: $r->string('created_at'),
            taxInLocalCurrency: $r->nullableObject('tax_in_local_currency', TransactionTaxInLocalCurrency::fromReader(...)),
            raw: $r->data(),
            meta: $meta,
        );
    }

    /**
     * The object in its wire form: the known fields over `raw`, so fields this
     * SDK version does not know survive a round trip.
     *
     * @return array<mixed>
     */
    public function toArray(): array
    {
        $out = [
            'id' => $this->id,
            'object' => $this->object,
            'livemode' => $this->livemode,
            'reference' => $this->reference,
            'calculation' => $this->calculation,
            'source' => Values::enum($this->source),
            'seller' => $this->seller,
            'currency' => $this->currency,
            'pricing' => Values::enum($this->pricing),
            'date' => $this->date,
            'rounding' => Values::enum($this->rounding),
            'marketplace' => $this->marketplace,
            'customer' => $this->customer->toArray(),
            'customer_tax_id' => $this->customerTaxId?->toArray(),
            'warnings' => array_map(static fn (Warning $v): array => $v->toArray(), $this->warnings),
            'totals' => $this->totals->toArray(),
            'lines' => array_map(static fn (CalculationLine|ImportedLine $v): array => $v->toArray(), $this->lines),
            'release' => $this->release,
            'engine' => $this->engine,
            'reversed' => $this->reversed->toArray(),
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt,
        ];

        if ($this->taxInLocalCurrency !== null) {
            $out['tax_in_local_currency'] = $this->taxInLocalCurrency->toArray();
        }

        return array_merge($this->raw, $out);
    }
}
