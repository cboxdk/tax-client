<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/StateCoverage` by bin/generate.php; do not edit.
 */
readonly class StateCoverage
{
    /**
     * @param  string  $stateRate  The general state rate in percent, `0` where the state levies no general sales tax.
     * @param  bool  $bracketTable  Small sales are priced from the state's bracket table; `state_rate` is its rate on each whole dollar.
     * @param  list<StateCoverageGap>  $gaps
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $state,
        public string $name,
        public string $stateRate,
        public bool $bracketTable,
        public StateCoverageLocal $local,
        public StateCoverageDelivery $delivery,
        public StateCoverageProducts $products,
        public array $gaps,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'StateCoverage'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            state: $r->string('state'),
            name: $r->string('name'),
            stateRate: $r->string('state_rate'),
            bracketTable: $r->bool('bracket_table'),
            local: $r->object('local', StateCoverageLocal::fromReader(...)),
            delivery: $r->object('delivery', StateCoverageDelivery::fromReader(...)),
            products: $r->object('products', StateCoverageProducts::fromReader(...)),
            gaps: $r->list('gaps', StateCoverageGap::fromReader(...)),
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
            'state' => $this->state,
            'name' => $this->name,
            'state_rate' => $this->stateRate,
            'bracket_table' => $this->bracketTable,
            'local' => $this->local->toArray(),
            'delivery' => $this->delivery->toArray(),
            'products' => $this->products->toArray(),
            'gaps' => array_map(static fn (StateCoverageGap $v): array => $v->toArray(), $this->gaps),
        ]);
    }
}
