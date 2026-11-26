<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\CustomerType;
use Cbox\TaxClient\Generated\Enums\PurchaserType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Customer` by bin/generate.php; do not edit.
 */
readonly class Customer
{
    /**
     * @param  ?TaxIdCheck  $taxIdCheck  The registry check made when the number was last set, kept as evidence.
     * @param  list<Exemption>  $exemptions
     * @param  array<string>  $metadata
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public CustomerType|string $type,
        public ?string $name,
        public ?string $email,
        public CustomerAddress $address,
        public ?string $taxId,
        public ?TaxIdCheck $taxIdCheck,
        public PurchaserType|string|null $purchaser,
        public array $exemptions,
        public array $metadata,
        public string $createdAt,
        public string $updatedAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Customer'), $meta);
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
            type: $r->enum('type', CustomerType::class),
            name: $r->nullableString('name'),
            email: $r->nullableString('email'),
            address: $r->object('address', CustomerAddress::fromReader(...)),
            taxId: $r->nullableString('tax_id'),
            taxIdCheck: $r->nullableObject('tax_id_check', TaxIdCheck::fromReader(...)),
            purchaser: $r->nullableEnum('purchaser', PurchaserType::class),
            exemptions: $r->list('exemptions', Exemption::fromReader(...)),
            metadata: $r->stringMap('metadata'),
            createdAt: $r->string('created_at'),
            updatedAt: $r->string('updated_at'),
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
            'type' => Values::enum($this->type),
            'name' => $this->name,
            'email' => $this->email,
            'address' => $this->address->toArray(),
            'tax_id' => $this->taxId,
            'tax_id_check' => $this->taxIdCheck?->toArray(),
            'purchaser' => Values::enum($this->purchaser),
            'exemptions' => array_map(static fn (Exemption $v): array => $v->toArray(), $this->exemptions),
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ]);
    }
}
