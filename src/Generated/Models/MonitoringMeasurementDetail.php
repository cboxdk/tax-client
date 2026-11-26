<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\MonitoringMeasurementRegime;
use Cbox\TaxClient\Generated\Enums\MonitoringStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/paths/~1v1~1monitoring~1{jurisdiction}/get/responses/200/content/application~1json/schema` by bin/generate.php; do not edit.
 */
readonly class MonitoringMeasurementDetail
{
    /**
     * @param  MonitoringMeasurementRegime|string  $regime  `eu_sme`: the EU small-business exemption, for a seller with a `small_business` registration.
     * @param  string  $jurisdiction  `EU` is the EUR 10,000 distance-sales threshold. `SME-NL` is a member state's small-business threshold and `SME-EU` the EUR 100,000 Union cap on the exemption in other member states.
     * @param  MonitoringStatus|string  $status  `unknown` means it cannot be measured (a missing exchange rate, no threshold), never that all is well.
     * @param  string  $currency  The threshold's own currency: EUR for OSS, USD for the US.
     * @param  string  $amount  A decimal string in the currency's decimals.
     * @param  ?float  $progress  Share of the threshold reached, 1 = crossed.
     * @param  list<string>  $caveats
     * @param  list<CountedTransaction>  $countedTransactions
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $seller,
        public MonitoringMeasurementRegime|string $regime,
        public string $jurisdiction,
        public MonitoringStatus|string $status,
        public MonitoringMeasurementPeriod $period,
        public string $currency,
        public string $amount,
        public int $transactions,
        public ?MonitoringMeasurementThreshold $threshold,
        public ?float $progress,
        public string $reason,
        public MonitoringMeasurementLaw $law,
        public array $caveats,
        public string $measuredAt,
        public array $countedTransactions,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'MonitoringMeasurementDetail'), $meta);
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
            seller: $r->string('seller'),
            regime: $r->enum('regime', MonitoringMeasurementRegime::class),
            jurisdiction: $r->string('jurisdiction'),
            status: $r->enum('status', MonitoringStatus::class),
            period: $r->object('period', MonitoringMeasurementPeriod::fromReader(...)),
            currency: $r->string('currency'),
            amount: $r->string('amount'),
            transactions: $r->int('transactions'),
            threshold: $r->nullableObject('threshold', MonitoringMeasurementThreshold::fromReader(...)),
            progress: $r->nullableFloat('progress'),
            reason: $r->string('reason'),
            law: $r->object('law', MonitoringMeasurementLaw::fromReader(...)),
            caveats: $r->stringList('caveats'),
            measuredAt: $r->string('measured_at'),
            countedTransactions: $r->list('counted_transactions', CountedTransaction::fromReader(...)),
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
            'seller' => $this->seller,
            'regime' => Values::enum($this->regime),
            'jurisdiction' => $this->jurisdiction,
            'status' => Values::enum($this->status),
            'period' => $this->period->toArray(),
            'currency' => $this->currency,
            'amount' => $this->amount,
            'transactions' => $this->transactions,
            'threshold' => $this->threshold?->toArray(),
            'progress' => $this->progress,
            'reason' => $this->reason,
            'law' => $this->law->toArray(),
            'caveats' => $this->caveats,
            'measured_at' => $this->measuredAt,
            'counted_transactions' => array_map(static fn (CountedTransaction $v): array => $v->toArray(), $this->countedTransactions),
        ]);
    }
}
