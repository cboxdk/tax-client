<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\Pricing;
use Cbox\TaxClient\Generated\Enums\Rounding;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Calculation` by bin/generate.php; do not edit.
 */
readonly class Calculation
{
    /**
     * @param  list<Warning>  $warnings  Things about the request that changed the answer, with the field that would change it back.
     * @param  ?CalculationTaxInLocalCurrency  $taxInLocalCurrency  The tax in the place of supply's currency, at the ECB rate for the tax date, when the invoice is in another currency (VAT Directive art. 91 requires the invoice to state it). Null when the currencies are the same, or when lines are taxed in places with different currencies.
     * @param  list<CalculationLine>  $lines
     * @param  bool  $needsReview  At least one line is less than fully confident.
     * @param  string  $release  The cadastre release that answered, such as 2026.09.23-283.
     * @param  string  $engine  The engine and version, such as laravel-tax 0.15.0.
     * @param  list<Charge>|null  $charges  Charges on the document as a whole, beside its lines (a per-delivery fee). Absent on calculations made before 2026-12-07.
     * @param  ?string  $payable  What the buyer pays: the gross plus every charge beside the price on the lines and on the document (a deposit, a bag levy). Absent on calculations made before 2026-12-07.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $status,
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
        public ?CalculationTaxInLocalCurrency $taxInLocalCurrency,
        public array $lines,
        public bool $needsReview,
        public string $release,
        public string $engine,
        public string $expiresAt,
        public string $createdAt,
        public ?array $charges = null,
        public ?string $payable = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Calculation'), $meta);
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
            status: $r->string('status'),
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
            taxInLocalCurrency: $r->nullableObject('tax_in_local_currency', CalculationTaxInLocalCurrency::fromReader(...)),
            lines: $r->list('lines', CalculationLine::fromReader(...)),
            needsReview: $r->bool('needs_review'),
            release: $r->string('release'),
            engine: $r->string('engine'),
            expiresAt: $r->string('expires_at'),
            createdAt: $r->string('created_at'),
            charges: $r->nullableList('charges', Charge::fromReader(...)),
            payable: $r->nullableString('payable'),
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
            'status' => $this->status,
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
            'tax_in_local_currency' => $this->taxInLocalCurrency?->toArray(),
            'lines' => array_map(static fn (CalculationLine $v): array => $v->toArray(), $this->lines),
            'needs_review' => $this->needsReview,
            'release' => $this->release,
            'engine' => $this->engine,
            'expires_at' => $this->expiresAt,
            'created_at' => $this->createdAt,
        ];

        if ($this->charges !== null) {
            $out['charges'] = array_map(static fn (Charge $v): array => $v->toArray(), $this->charges);
        }

        if ($this->payable !== null) {
            $out['payable'] = $this->payable;
        }

        return array_merge($this->raw, $out);
    }
}
