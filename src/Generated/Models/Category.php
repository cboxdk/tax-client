<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/Category` by bin/generate.php; do not edit.
 */
readonly class Category
{
    /**
     * @param  list<string>  $regions
     * @param  ?string  $cites  The law that defines the category.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $key,
        public string $name,
        public ?string $description,
        public ?string $parent,
        public array $regions,
        public ?string $cites,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Category'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            key: $r->string('key'),
            name: $r->string('name'),
            description: $r->nullableString('description'),
            parent: $r->nullableString('parent'),
            regions: $r->stringList('regions'),
            cites: $r->nullableString('cites'),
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
            'key' => $this->key,
            'name' => $this->name,
            'description' => $this->description,
            'parent' => $this->parent,
            'regions' => $this->regions,
            'cites' => $this->cites,
        ]);
    }
}
