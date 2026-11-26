<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/RegistrationThreshold/properties/obligations/items/properties/deadline` by bin/generate.php; do not edit.
 */
readonly class RegistrationThresholdObligationDeadline
{
    /**
     * @param  ?string  $label  The deadline in plain English.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $kind,
        public ?string $label,
        public ?int $days = null,
        public ?int $months = null,
        public ?int $month = null,
        public ?int $day = null,
        public ?int $annualReturnMonth = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationThresholdObligationDeadline'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            kind: $r->nullableString('kind'),
            label: $r->nullableString('label'),
            days: $r->nullableInt('days'),
            months: $r->nullableInt('months'),
            month: $r->nullableInt('month'),
            day: $r->nullableInt('day'),
            annualReturnMonth: $r->nullableInt('annual_return_month'),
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
            'kind' => $this->kind,
            'label' => $this->label,
        ];

        if ($this->days !== null) {
            $out['days'] = $this->days;
        }

        if ($this->months !== null) {
            $out['months'] = $this->months;
        }

        if ($this->month !== null) {
            $out['month'] = $this->month;
        }

        if ($this->day !== null) {
            $out['day'] = $this->day;
        }

        if ($this->annualReturnMonth !== null) {
            $out['annual_return_month'] = $this->annualReturnMonth;
        }

        return array_merge($this->raw, $out);
    }
}
