<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegisterLicenceInterval;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegisterLicence` by bin/generate.php; do not edit.
 */
readonly class RegisterLicence
{
    /**
     * @param  int  $dueDay  A month's report is due by this day of the next month.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public bool $livemode,
        public RegisterLicenceInterval|string $interval,
        public int $dueDay,
        public ?RegisterLicenceNextReport $nextReport,
        public ?RegisterLicenceReport $latestReport,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegisterLicence'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            livemode: $r->bool('livemode'),
            interval: $r->enum('interval', RegisterLicenceInterval::class),
            dueDay: $r->int('due_day'),
            nextReport: $r->nullableObject('next_report', RegisterLicenceNextReport::fromReader(...)),
            latestReport: $r->nullableObject('latest_report', RegisterLicenceReport::fromReader(...)),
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
            'object' => $this->object,
            'livemode' => $this->livemode,
            'interval' => Values::enum($this->interval),
            'due_day' => $this->dueDay,
            'next_report' => $this->nextReport?->toArray(),
            'latest_report' => $this->latestReport?->toArray(),
        ]);
    }
}
