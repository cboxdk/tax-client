<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\DeliveryCoverageTaxableGoods;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/DeliveryCoverage` by bin/generate.php; do not edit.
 */
readonly class DeliveryCoverage
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public DeliveryCoverageTaxableGoods|string $taxableGoods,
        public DeliveryCoverageTaxableGoods|string $exemptGoods,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'DeliveryCoverage'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            taxableGoods: $r->enum('taxable_goods', DeliveryCoverageTaxableGoods::class),
            exemptGoods: $r->enum('exempt_goods', DeliveryCoverageTaxableGoods::class),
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
            'taxable_goods' => Values::enum($this->taxableGoods),
            'exempt_goods' => Values::enum($this->exemptGoods),
        ]);
    }
}
