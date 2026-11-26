<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationThresholdBinds;
use Cbox\TaxClient\Generated\Enums\RegistrationThresholdKind;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegistrationThreshold` by bin/generate.php; do not edit.
 */
readonly class RegistrationThreshold
{
    /**
     * @param  bool  $noThreshold  The law states no figure: whoever it binds registers from the first taxable supply, and `conditions` is empty. The UK's Schedule 1A is one: a seller not established in the UK (`binds: remote_seller`). `obligations` count from that first supply.
     * @param  ?string  $basis  What counts toward the test, in words.
     * @param  ?string  $crossing  What crossing the limit does, as the register types it.
     * @param  list<RegistrationThresholdCondition>  $conditions
     * @param  ?string  $combinator  How two conditions combine: sales_and_transactions needs both.
     * @param  list<RegistrationThresholdMeasurementRule>  $measurementRules
     * @param  list<RegistrationThresholdObligation>  $obligations
     * @param  list<RegistrationThresholdUnresolved>  $unresolved  Provisions that can change the answer and that the register does not evaluate.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationThresholdKind|string $kind,
        public RegistrationThresholdBinds|string|null $binds,
        public bool $noThreshold,
        public ?string $basis,
        public ?string $crossing,
        public array $conditions,
        public ?string $combinator,
        public array $measurementRules,
        public array $obligations,
        public array $unresolved,
        public RegistrationThresholdLaw $law,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationThreshold'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            kind: $r->enum('kind', RegistrationThresholdKind::class),
            binds: $r->nullableEnum('binds', RegistrationThresholdBinds::class),
            noThreshold: $r->bool('no_threshold'),
            basis: $r->nullableString('basis'),
            crossing: $r->nullableString('crossing'),
            conditions: $r->list('conditions', RegistrationThresholdCondition::fromReader(...)),
            combinator: $r->nullableString('combinator'),
            measurementRules: $r->list('measurement_rules', RegistrationThresholdMeasurementRule::fromReader(...)),
            obligations: $r->list('obligations', RegistrationThresholdObligation::fromReader(...)),
            unresolved: $r->list('unresolved', RegistrationThresholdUnresolved::fromReader(...)),
            law: $r->object('law', RegistrationThresholdLaw::fromReader(...)),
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
            'kind' => Values::enum($this->kind),
            'binds' => Values::enum($this->binds),
            'no_threshold' => $this->noThreshold,
            'basis' => $this->basis,
            'crossing' => $this->crossing,
            'conditions' => array_map(static fn (RegistrationThresholdCondition $v): array => $v->toArray(), $this->conditions),
            'combinator' => $this->combinator,
            'measurement_rules' => array_map(static fn (RegistrationThresholdMeasurementRule $v): array => $v->toArray(), $this->measurementRules),
            'obligations' => array_map(static fn (RegistrationThresholdObligation $v): array => $v->toArray(), $this->obligations),
            'unresolved' => array_map(static fn (RegistrationThresholdUnresolved $v): array => $v->toArray(), $this->unresolved),
            'law' => $this->law->toArray(),
        ]);
    }
}
