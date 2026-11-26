<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/MonitoringMeasurement/properties/period` by bin/generate.php; do not edit.
 */
readonly class MonitoringMeasurementPeriod
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $kind = null,
        public ?string $start = null,
        public ?string $end = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'MonitoringMeasurementPeriod'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            kind: $r->nullableString('kind'),
            start: $r->nullableString('start'),
            end: $r->nullableString('end'),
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

        if ($this->kind !== null) {
            $out['kind'] = $this->kind;
        }

        if ($this->start !== null) {
            $out['start'] = $this->start;
        }

        if ($this->end !== null) {
            $out['end'] = $this->end;
        }

        return array_merge($this->raw, $out);
    }
}
