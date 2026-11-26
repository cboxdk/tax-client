<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/ImportedLine/properties/invoiced/properties/breakdown/items` by bin/generate.php; do not edit.
 */
readonly class ImportedLineInvoicedBreakdown
{
    /**
     * @param  string  $rate  A rate in percent, as an exact decimal string between 0 and 100: `"25"`, `"7.25"`. The register's own `percentage` type (data.cboxtax.com/schema/2.6.1.json), copied here so this document stands alone. Never parse it into a float.
     * @param  string  $taxable  A decimal string in the currency's decimals.
     * @param  string  $tax  A decimal string in the currency's decimals.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $authority,
        public string $level,
        public string $rate,
        public string $taxable,
        public string $tax,
        public ?string $code = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'ImportedLineInvoicedBreakdown'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            authority: $r->string('authority'),
            level: $r->string('level'),
            rate: $r->string('rate'),
            taxable: $r->string('taxable'),
            tax: $r->string('tax'),
            code: $r->nullableString('code'),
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
            'authority' => $this->authority,
            'level' => $this->level,
            'rate' => $this->rate,
            'taxable' => $this->taxable,
            'tax' => $this->tax,
        ];

        if ($this->code !== null) {
            $out['code'] = $this->code;
        }

        return array_merge($this->raw, $out);
    }
}
