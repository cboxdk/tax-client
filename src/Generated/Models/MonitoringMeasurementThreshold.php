<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/MonitoringMeasurement/properties/threshold` by bin/generate.php; do not edit.
 */
readonly class MonitoringMeasurementThreshold
{
    /**
     * @param  ?string  $amount  A decimal string in the currency's decimals.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $amount = null,
        public ?int $transactions = null,
        public ?string $combinator = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'MonitoringMeasurementThreshold'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            amount: $r->nullableString('amount'),
            transactions: $r->nullableInt('transactions'),
            combinator: $r->nullableString('combinator'),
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
        $out = [];

        if ($this->amount !== null) {
            $out['amount'] = $this->amount;
        }

        if ($this->transactions !== null) {
            $out['transactions'] = $this->transactions;
        }

        if ($this->combinator !== null) {
            $out['combinator'] = $this->combinator;
        }

        return array_merge($this->raw, $out);
    }
}
