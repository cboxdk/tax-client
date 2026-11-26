<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/RegisterLicenceSeller` by bin/generate.php; do not edit.
 */
readonly class RegisterLicenceSeller
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $name,
        public ?string $country = null,
        public ?string $taxId = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegisterLicenceSeller'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            name: $r->string('name'),
            country: $r->nullableString('country'),
            taxId: $r->nullableString('tax_id'),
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
            'name' => $this->name,
        ];

        if ($this->country !== null) {
            $out['country'] = $this->country;
        }

        if ($this->taxId !== null) {
            $out['tax_id'] = $this->taxId;
        }

        return array_merge($this->raw, $out);
    }
}
