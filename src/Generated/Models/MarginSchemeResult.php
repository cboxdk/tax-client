<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\MarginGoods;
use Cbox\TaxClient\Generated\Enums\MarginMethod;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/MarginSchemeResult` by bin/generate.php; do not edit.
 */
readonly class MarginSchemeResult
{
    /**
     * @param  MarginGoods|string  $goods  The class of goods, which decides the invoice mention and, in some states, whether the per-period method is open.
     * @param  MarginMethod|string  $method  `individual`: the VAT is computed on this sale's own margin. `global`: on the return period's sales less its purchases (the Dutch globalisatieregeling, the German Gesamtdifferenz, UK global accounting), so one sale has no VAT figure.
     * @param  string  $purchasePrice  A decimal string in the currency's decimals.
     * @param  string  $margin  Selling price less purchase price, VAT included; never below zero.
     * @param  bool  $taxComputable  False under the `global` method: the VAT exists only on the return, and the line's `tax` and `net` are null.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public MarginGoods|string $goods,
        public MarginMethod|string $method,
        public string $purchasePrice,
        public string $margin,
        public bool $taxComputable,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'MarginSchemeResult'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            goods: $r->enum('goods', MarginGoods::class),
            method: $r->enum('method', MarginMethod::class),
            purchasePrice: $r->string('purchase_price'),
            margin: $r->string('margin'),
            taxComputable: $r->bool('tax_computable'),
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
            'goods' => Values::enum($this->goods),
            'method' => Values::enum($this->method),
            'purchase_price' => $this->purchasePrice,
            'margin' => $this->margin,
            'tax_computable' => $this->taxComputable,
        ]);
    }
}
