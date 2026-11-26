<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/StateCoverage/properties/products` by bin/generate.php; do not edit.
 */
readonly class StateCoverageProducts
{
    /**
     * @param  list<StateCoverageProductsCategory>  $categories  Categories the state has its own rule for. Anything else is taxed at the state rate.
     * @param  int  $priceThresholds  Price caps in force, such as an exemption for clothing under a price.
     * @param  int  $holidays  Sales tax holidays the register publishes for the state.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public array $categories,
        public int $priceThresholds,
        public int $holidays,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'StateCoverageProducts'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            categories: $r->list('categories', StateCoverageProductsCategory::fromReader(...)),
            priceThresholds: $r->int('price_thresholds'),
            holidays: $r->int('holidays'),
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
            'categories' => array_map(static fn (StateCoverageProductsCategory $v): array => $v->toArray(), $this->categories),
            'price_thresholds' => $this->priceThresholds,
            'holidays' => $this->holidays,
        ]);
    }
}
