<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\TaxIdCheckStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/TaxIdCheck` by bin/generate.php; do not edit.
 */
readonly class TaxIdCheck
{
    /**
     * @param  TaxIdCheckStatus|string  $status  `unchecked`: no registry exists for the country here; the number is kept as given.
     * @param  string  $source  vies, hmrc, abn, sandbox in test, or none when unchecked.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $value,
        public string $country,
        public TaxIdCheckStatus|string $status,
        public string $source,
        public string $checkedAt,
        public ?string $name = null,
        public ?string $consultationReference = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'TaxIdCheck'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            value: $r->string('value'),
            country: $r->string('country'),
            status: $r->enum('status', TaxIdCheckStatus::class),
            source: $r->string('source'),
            checkedAt: $r->string('checked_at'),
            name: $r->nullableString('name'),
            consultationReference: $r->nullableString('consultation_reference'),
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
            'value' => $this->value,
            'country' => $this->country,
            'status' => Values::enum($this->status),
            'source' => $this->source,
            'checked_at' => $this->checkedAt,
        ];

        if ($this->name !== null) {
            $out['name'] = $this->name;
        }

        if ($this->consultationReference !== null) {
            $out['consultation_reference'] = $this->consultationReference;
        }

        return array_merge($this->raw, $out);
    }
}
