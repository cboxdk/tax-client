<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Where the rate was read from.
 *
 * Generated from `#/components/schemas/CalculationLine/properties/source` by bin/generate.php; do not edit.
 */
readonly class CalculationLineSource
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $release,
        public ?string $effectiveFrom,
        public ?string $sectionHash,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CalculationLineSource'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            release: $r->nullableString('release'),
            effectiveFrom: $r->nullableString('effective_from'),
            sectionHash: $r->nullableString('section_hash'),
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
            'release' => $this->release,
            'effective_from' => $this->effectiveFrom,
            'section_hash' => $this->sectionHash,
        ]);
    }
}
