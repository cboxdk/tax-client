<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/Obligation/properties/measured` by bin/generate.php; do not edit.
 */
readonly class ObligationMeasured
{
    /**
     * @param  string  $amount  A decimal string in the currency's decimals.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $amount,
        public string $currency,
        public int $transactions,
        public ObligationMeasuredWindow $window,
        public ?float $progress,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'ObligationMeasured'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            amount: $r->string('amount'),
            currency: $r->string('currency'),
            transactions: $r->int('transactions'),
            window: $r->object('window', ObligationMeasuredWindow::fromReader(...)),
            progress: $r->nullableFloat('progress'),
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
            'amount' => $this->amount,
            'currency' => $this->currency,
            'transactions' => $this->transactions,
            'window' => $this->window->toArray(),
            'progress' => $this->progress,
        ]);
    }
}
