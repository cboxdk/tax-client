<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\ExemptionType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Exemption` by bin/generate.php; do not edit.
 */
readonly class Exemption
{
    /**
     * @param  string  $reference  The certificate or permit number.
     * @param  list<string>|null  $countries
     * @param  list<string>|null  $subdivisions
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ExemptionType|string $type,
        public string $reference,
        public ?array $countries = null,
        public ?array $subdivisions = null,
        public ?string $validFrom = null,
        public ?string $validUntil = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Exemption'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            type: $r->enum('type', ExemptionType::class),
            reference: $r->string('reference'),
            countries: $r->nullableStringList('countries'),
            subdivisions: $r->nullableStringList('subdivisions'),
            validFrom: $r->nullableString('valid_from'),
            validUntil: $r->nullableString('valid_until'),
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
            'type' => Values::enum($this->type),
            'reference' => $this->reference,
        ];

        if ($this->countries !== null) {
            $out['countries'] = $this->countries;
        }

        if ($this->subdivisions !== null) {
            $out['subdivisions'] = $this->subdivisions;
        }

        if ($this->validFrom !== null) {
            $out['valid_from'] = $this->validFrom;
        }

        if ($this->validUntil !== null) {
            $out['valid_until'] = $this->validUntil;
        }

        return array_merge($this->raw, $out);
    }
}
