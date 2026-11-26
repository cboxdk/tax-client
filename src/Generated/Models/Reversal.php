<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/Reversal` by bin/generate.php; do not edit.
 */
readonly class Reversal
{
    /**
     * @param  list<ReversalLine>  $lines
     * @param  array<string>  $metadata
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $transaction,
        public ?string $reference,
        public ?string $reason,
        public string $currency,
        public Totals $totals,
        public array $lines,
        public array $metadata,
        public string $createdAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Reversal'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->string('id'),
            object: $r->string('object'),
            livemode: $r->bool('livemode'),
            transaction: $r->string('transaction'),
            reference: $r->nullableString('reference'),
            reason: $r->nullableString('reason'),
            currency: $r->string('currency'),
            totals: $r->object('totals', Totals::fromReader(...)),
            lines: $r->list('lines', ReversalLine::fromReader(...)),
            metadata: $r->stringMap('metadata'),
            createdAt: $r->string('created_at'),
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
            'id' => $this->id,
            'object' => $this->object,
            'livemode' => $this->livemode,
            'transaction' => $this->transaction,
            'reference' => $this->reference,
            'reason' => $this->reason,
            'currency' => $this->currency,
            'totals' => $this->totals->toArray(),
            'lines' => array_map(static fn (ReversalLine $v): array => $v->toArray(), $this->lines),
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt,
        ]);
    }
}
