<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/StateCoverage/properties/products/properties/categories/items` by bin/generate.php; do not edit.
 */
readonly class StateCoverageProductsCategory
{
    /**
     * @param  bool  $conditional  The answer depends on facts about the product or the buyer; a line may come back with `open_facts`.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $key,
        public string $treatment,
        public bool $conditional,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'StateCoverageProductsCategory'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            key: $r->string('key'),
            treatment: $r->string('treatment'),
            conditional: $r->bool('conditional'),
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
            'key' => $this->key,
            'treatment' => $this->treatment,
            'conditional' => $this->conditional,
        ]);
    }
}
