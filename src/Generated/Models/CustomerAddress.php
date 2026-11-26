<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/Customer/properties/address` by bin/generate.php; do not edit.
 */
readonly class CustomerAddress
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $country,
        public ?string $subdivision,
        public ?string $postalCode,
        public ?string $city,
        public ?string $line1,
        public ?string $line2,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CustomerAddress'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            country: $r->nullableString('country'),
            subdivision: $r->nullableString('subdivision'),
            postalCode: $r->nullableString('postal_code'),
            city: $r->nullableString('city'),
            line1: $r->nullableString('line1'),
            line2: $r->nullableString('line2'),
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
            'country' => $this->country,
            'subdivision' => $this->subdivision,
            'postal_code' => $this->postalCode,
            'city' => $this->city,
            'line1' => $this->line1,
            'line2' => $this->line2,
        ]);
    }
}
