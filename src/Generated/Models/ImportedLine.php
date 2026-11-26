<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * A line of a sale made elsewhere (a file's row, an invoice in Stripe), recorded
 * as invoiced and never recalculated.
 *
 * Generated from `#/components/schemas/ImportedLine` by bin/generate.php; do not edit.
 */
readonly class ImportedLine
{
    /**
     * @param  string  $amount  A decimal string in the currency's decimals.
     * @param  string  $jurisdiction  Where the customer was: `FR`, or `US-WA` for a state.
     * @param  ?string  $rate  Not recalculated, so no rate is claimed.
     * @param  string  $net  A decimal string in the currency's decimals.
     * @param  string  $tax  The tax as invoiced.
     * @param  string  $gross  A decimal string in the currency's decimals.
     * @param  list<mixed>|null  $invoiceMentions
     * @param  list<mixed>|null  $limits
     * @param  list<mixed>|null  $openFacts
     * @param  list<mixed>|null  $breakdown
     * @param  ?ImportedLineInvoiced  $invoiced  How the other system taxed the line, where it said. Reports and returns book the line this way. Null when it did not say, as for a file's row; monitoring then counts the line as taxable.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $amount,
        public int $quantity,
        public ?string $category,
        public bool $categoryAssumed,
        public string $treatment,
        public string $jurisdiction,
        public ?string $rate,
        public string $net,
        public string $tax,
        public string $gross,
        public bool $confident,
        public string $reason,
        public ?string $commodityCode = null,
        public ?string $delivery = null,
        public ?string $rateKind = null,
        public ?string $confidence = null,
        public ?array $invoiceMentions = null,
        public ?array $limits = null,
        public ?array $openFacts = null,
        public ?array $breakdown = null,
        public ?string $source = null,
        public ?ImportedLineInvoiced $invoiced = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'ImportedLine'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->string('id'),
            amount: $r->string('amount'),
            quantity: $r->int('quantity'),
            category: $r->nullableString('category'),
            categoryAssumed: $r->bool('category_assumed'),
            treatment: $r->string('treatment'),
            jurisdiction: $r->string('jurisdiction'),
            rate: $r->nullableString('rate'),
            net: $r->string('net'),
            tax: $r->string('tax'),
            gross: $r->string('gross'),
            confident: $r->bool('confident'),
            reason: $r->string('reason'),
            commodityCode: $r->nullableString('commodity_code'),
            delivery: $r->nullableString('delivery'),
            rateKind: $r->nullableString('rate_kind'),
            confidence: $r->nullableString('confidence'),
            invoiceMentions: $r->nullableMixedList('invoice_mentions'),
            limits: $r->nullableMixedList('limits'),
            openFacts: $r->nullableMixedList('open_facts'),
            breakdown: $r->nullableMixedList('breakdown'),
            source: $r->nullableString('source'),
            invoiced: $r->nullableObject('invoiced', ImportedLineInvoiced::fromReader(...)),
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
            'amount' => $this->amount,
            'quantity' => $this->quantity,
            'category' => $this->category,
            'category_assumed' => $this->categoryAssumed,
            'treatment' => $this->treatment,
            'jurisdiction' => $this->jurisdiction,
            'rate' => $this->rate,
            'net' => $this->net,
            'tax' => $this->tax,
            'gross' => $this->gross,
            'confident' => $this->confident,
            'reason' => $this->reason,
        ];

        if ($this->commodityCode !== null) {
            $out['commodity_code'] = $this->commodityCode;
        }

        if ($this->delivery !== null) {
            $out['delivery'] = $this->delivery;
        }

        if ($this->rateKind !== null) {
            $out['rate_kind'] = $this->rateKind;
        }

        if ($this->confidence !== null) {
            $out['confidence'] = $this->confidence;
        }

        if ($this->invoiceMentions !== null) {
            $out['invoice_mentions'] = $this->invoiceMentions;
        }

        if ($this->limits !== null) {
            $out['limits'] = $this->limits;
        }

        if ($this->openFacts !== null) {
            $out['open_facts'] = $this->openFacts;
        }

        if ($this->breakdown !== null) {
            $out['breakdown'] = $this->breakdown;
        }

        if ($this->source !== null) {
            $out['source'] = $this->source;
        }

        if ($this->invoiced !== null) {
            $out['invoiced'] = $this->invoiced->toArray();
        }

        return array_merge($this->raw, $out);
    }
}
