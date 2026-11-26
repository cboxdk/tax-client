<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/CalculationLine/properties/portions/items` by bin/generate.php; do not edit.
 */
readonly class CalculationLinePortion
{
    /**
     * @param  string  $rate  A rate in percent, as an exact decimal string between 0 and 100: `"25"`, `"7.25"`. The register's own `percentage` type (data.cboxtax.com/schema/2.6.1.json), copied here so this document stands alone. Never parse it into a float.
     * @param  string  $net  A decimal string in the currency's decimals.
     * @param  string  $tax  A decimal string in the currency's decimals.
     * @param  string  $gross  A decimal string in the currency's decimals.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $jurisdiction,
        public string $treatment,
        public string $rate,
        public string $net,
        public string $tax,
        public string $gross,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CalculationLinePortion'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            jurisdiction: $r->string('jurisdiction'),
            treatment: $r->string('treatment'),
            rate: $r->string('rate'),
            net: $r->string('net'),
            tax: $r->string('tax'),
            gross: $r->string('gross'),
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
            'jurisdiction' => $this->jurisdiction,
            'treatment' => $this->treatment,
            'rate' => $this->rate,
            'net' => $this->net,
            'tax' => $this->tax,
            'gross' => $this->gross,
        ]);
    }
}
