<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\EuThreshold;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/EuThresholdDeclaration` by bin/generate.php; do not edit.
 */
readonly class EuThresholdDeclaration
{
    /**
     * @param  ?string  $since  Effective date, inclusive. Null marks a legacy declaration with no known start date.
     * @param  EuThreshold|string  $status  Where the seller stands against the EU's €10,000 threshold for distance sales (VAT Directive art. 59c). `unknown` taxes at the destination; staying on home-country VAT has to be asserted with `below`.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $since,
        public EuThreshold|string $status,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'EuThresholdDeclaration'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            since: $r->nullableString('since'),
            status: $r->enum('status', EuThreshold::class),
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
            'since' => $this->since,
            'status' => Values::enum($this->status),
        ]);
    }
}
