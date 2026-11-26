<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\AuditEventActorType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegisterLicenceReport/properties/reported_by` by bin/generate.php; do not edit.
 */
readonly class RegisterLicenceReportReportedBy
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public AuditEventActorType|string $type,
        public ?string $id,
        public ?string $label,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegisterLicenceReportReportedBy'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            type: $r->enum('type', AuditEventActorType::class),
            id: $r->nullableString('id'),
            label: $r->nullableString('label'),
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
            'type' => Values::enum($this->type),
            'id' => $this->id,
            'label' => $this->label,
        ]);
    }
}
