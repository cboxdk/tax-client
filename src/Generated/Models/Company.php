<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/Company` by bin/generate.php; do not edit.
 */
readonly class Company
{
    /**
     * @param  string  $source  vies, hmrc, abn, or sandbox in test.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $taxId,
        public string $country,
        public ?string $name,
        public ?CompanyAddress $address,
        public string $source,
        public string $checkedAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Company'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            taxId: $r->string('tax_id'),
            country: $r->string('country'),
            name: $r->nullableString('name'),
            address: $r->nullableObject('address', CompanyAddress::fromReader(...)),
            source: $r->string('source'),
            checkedAt: $r->string('checked_at'),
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
            'object' => $this->object,
            'tax_id' => $this->taxId,
            'country' => $this->country,
            'name' => $this->name,
            'address' => $this->address?->toArray(),
            'source' => $this->source,
            'checked_at' => $this->checkedAt,
        ]);
    }
}
