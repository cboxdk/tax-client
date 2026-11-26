<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\CalculationCustomerLocationPrecision;
use Cbox\TaxClient\Generated\Enums\CalculationCustomerLocationSource;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * How precisely the address was placed, which is how precisely local tax could be
 * read.
 *
 * Generated from `#/components/schemas/CalculationCustomer/properties/location` by bin/generate.php; do not edit.
 */
readonly class CalculationCustomerLocation
{
    /**
     * @param  CalculationCustomerLocationPrecision|string  $precision  `address`: the street address was matched (rooftop). `postal_code`: local rates read from the postcode, which in the US can span more than one city. `subdivision`: the state or province only, without any local share. `country`: all a national VAT or GST needs.
     * @param  CalculationCustomerLocationSource|string|null  $source  What matched the street address.
     * @param  bool  $rooftopAvailable  Whether a street address can place a sale in this state more precisely than its ZIP code. False where the state has no local tax, or where the register holds no local boundaries to place a street in; a street sent there is not looked up, since it would not change the answer.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public CalculationCustomerLocationPrecision|string $precision,
        public CalculationCustomerLocationSource|string|null $source,
        public bool $rooftopAvailable,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CalculationCustomerLocation'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            precision: $r->enum('precision', CalculationCustomerLocationPrecision::class),
            source: $r->nullableEnum('source', CalculationCustomerLocationSource::class),
            rooftopAvailable: $r->bool('rooftop_available'),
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
            'precision' => Values::enum($this->precision),
            'source' => Values::enum($this->source),
            'rooftop_available' => $this->rooftopAvailable,
        ]);
    }
}
