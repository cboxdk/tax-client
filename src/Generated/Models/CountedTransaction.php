<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/paths/~1v1~1monitoring~1{jurisdiction}/get/responses/200/content/application~1json/schema/properties/counted_transactions/items` by bin/generate.php; do not edit.
 */
readonly class CountedTransaction
{
    /**
     * @param  string  $net  A decimal string in the currency's decimals.
     * @param  string  $tax  A decimal string in the currency's decimals.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $transaction,
        public string $date,
        public string $jurisdiction,
        public string $currency,
        public string $net,
        public string $tax,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CountedTransaction'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            transaction: $r->string('transaction'),
            date: $r->string('date'),
            jurisdiction: $r->string('jurisdiction'),
            currency: $r->string('currency'),
            net: $r->string('net'),
            tax: $r->string('tax'),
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
        return array_merge($this->raw, [
            'transaction' => $this->transaction,
            'date' => $this->date,
            'jurisdiction' => $this->jurisdiction,
            'currency' => $this->currency,
            'net' => $this->net,
            'tax' => $this->tax,
        ]);
    }
}
