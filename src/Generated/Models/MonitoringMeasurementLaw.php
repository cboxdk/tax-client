<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/MonitoringMeasurement/properties/law` by bin/generate.php; do not edit.
 */
readonly class MonitoringMeasurementLaw
{
    /**
     * @param  ?string  $text  The law as the register quotes it.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $text = null,
        public ?string $source = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'MonitoringMeasurementLaw'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            text: $r->nullableString('text'),
            source: $r->nullableString('source'),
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

        if ($this->text !== null) {
            $out['text'] = $this->text;
        }

        if ($this->source !== null) {
            $out['source'] = $this->source;
        }

        return array_merge($this->raw, $out);
    }
}
