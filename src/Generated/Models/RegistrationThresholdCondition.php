<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationThresholdConditionOperator;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegistrationThreshold/properties/conditions/items` by bin/generate.php; do not edit.
 */
readonly class RegistrationThresholdCondition
{
    /**
     * @param  ?string  $amount  A decimal string in the currency's decimals.
     * @param  ?string  $counts  What the amount counts: gross, taxable, retail.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationThresholdConditionOperator|string|null $operator,
        public RegistrationWindow $window,
        public ?string $amount = null,
        public ?string $currency = null,
        public ?int $transactions = null,
        public ?string $counts = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationThresholdCondition'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            operator: $r->nullableEnum('operator', RegistrationThresholdConditionOperator::class),
            window: $r->object('window', RegistrationWindow::fromReader(...)),
            amount: $r->nullableString('amount'),
            currency: $r->nullableString('currency'),
            transactions: $r->nullableInt('transactions'),
            counts: $r->nullableString('counts'),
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
            'operator' => Values::enum($this->operator),
            'window' => $this->window->toArray(),
        ];

        if ($this->amount !== null) {
            $out['amount'] = $this->amount;
        }

        if ($this->currency !== null) {
            $out['currency'] = $this->currency;
        }

        if ($this->transactions !== null) {
            $out['transactions'] = $this->transactions;
        }

        if ($this->counts !== null) {
            $out['counts'] = $this->counts;
        }

        return array_merge($this->raw, $out);
    }
}
