<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Read out of the text the register prints. `postal_code` and `city` are null
 * where they cannot be told from the street; `formatted` is always what it said.
 *
 * Generated from `#/components/schemas/CompanyAddress` by bin/generate.php; do not edit.
 */
readonly class CompanyAddress
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $line1,
        public ?string $line2,
        public ?string $postalCode,
        public ?string $city,
        public string $country,
        public string $formatted,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CompanyAddress'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            line1: $r->nullableString('line1'),
            line2: $r->nullableString('line2'),
            postalCode: $r->nullableString('postal_code'),
            city: $r->nullableString('city'),
            country: $r->string('country'),
            formatted: $r->string('formatted'),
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
            'line1' => $this->line1,
            'line2' => $this->line2,
            'postal_code' => $this->postalCode,
            'city' => $this->city,
            'country' => $this->country,
            'formatted' => $this->formatted,
        ]);
    }
}
