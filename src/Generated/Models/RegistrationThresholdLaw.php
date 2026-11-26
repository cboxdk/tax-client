<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/RegistrationThreshold/properties/law` by bin/generate.php; do not edit.
 */
readonly class RegistrationThresholdLaw
{
    /**
     * @param  bool  $effectiveFromIsFloor  The rule applied at least from this date, possibly earlier.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $text,
        public ?string $source,
        public ?string $effectiveFrom,
        public bool $effectiveFromIsFloor,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationThresholdLaw'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            text: $r->nullableString('text'),
            source: $r->nullableString('source'),
            effectiveFrom: $r->nullableString('effective_from'),
            effectiveFromIsFloor: $r->bool('effective_from_is_floor'),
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
            'text' => $this->text,
            'source' => $this->source,
            'effective_from' => $this->effectiveFrom,
            'effective_from_is_floor' => $this->effectiveFromIsFloor,
        ]);
    }
}
