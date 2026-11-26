<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/ShipFrom` by bin/generate.php; do not edit.
 */
readonly class ShipFrom
{
    /**
     * @param  ?string  $line1  The street address. In the US, where the state sources at the origin, it places the seller's local rates at the rooftop.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $country,
        public ?string $subdivision = null,
        public ?string $postalCode = null,
        public ?string $city = null,
        public ?string $line1 = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'ShipFrom'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            country: $r->string('country'),
            subdivision: $r->nullableString('subdivision'),
            postalCode: $r->nullableString('postal_code'),
            city: $r->nullableString('city'),
            line1: $r->nullableString('line1'),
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
            'country' => $this->country,
        ];

        if ($this->subdivision !== null) {
            $out['subdivision'] = $this->subdivision;
        }

        if ($this->postalCode !== null) {
            $out['postal_code'] = $this->postalCode;
        }

        if ($this->city !== null) {
            $out['city'] = $this->city;
        }

        if ($this->line1 !== null) {
            $out['line1'] = $this->line1;
        }

        return array_merge($this->raw, $out);
    }
}
