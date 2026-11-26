<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\ImportedLineInvoicedTreatment;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/ImportedLine/properties/invoiced` by bin/generate.php; do not edit.
 */
readonly class ImportedLineInvoiced
{
    /**
     * @param  ?string  $rate  The rate charged, all its taxes together. Null when the other system named none.
     * @param  list<ImportedLineInvoicedBreakdown>  $breakdown  Each tax, where the line bore several (a US state and city).
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ImportedLineInvoicedTreatment|string $treatment,
        public ?string $rate,
        public array $breakdown,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'ImportedLineInvoiced'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            treatment: $r->enum('treatment', ImportedLineInvoicedTreatment::class),
            rate: $r->nullableString('rate'),
            breakdown: $r->list('breakdown', ImportedLineInvoicedBreakdown::fromReader(...)),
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
            'treatment' => Values::enum($this->treatment),
            'rate' => $this->rate,
            'breakdown' => array_map(static fn (ImportedLineInvoicedBreakdown $v): array => $v->toArray(), $this->breakdown),
        ]);
    }
}
