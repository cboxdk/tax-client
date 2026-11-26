<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\CustomerType;
use Cbox\TaxClient\Generated\Enums\PurchaserType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/CalculationCustomer` by bin/generate.php; do not edit.
 */
readonly class CalculationCustomer
{
    /**
     * @param  ?string  $id  The saved customer used, if any.
     * @param  CustomerType|string  $treatedAs  How the buyer was taxed. A business customer across a border without a valid VAT number is taxed as a consumer, as the law requires; `warnings` then says why.
     * @param  CalculationCustomerLocation  $location  How precisely the address was placed, which is how precisely local tax could be read.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $id,
        public CustomerType|string $type,
        public CalculationCustomerAddress $address,
        public ?string $taxId,
        public PurchaserType|string|null $purchaser,
        public CustomerType|string $treatedAs,
        public CalculationCustomerLocation $location,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'CalculationCustomer'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->nullableString('id'),
            type: $r->enum('type', CustomerType::class),
            address: $r->object('address', CalculationCustomerAddress::fromReader(...)),
            taxId: $r->nullableString('tax_id'),
            purchaser: $r->nullableEnum('purchaser', PurchaserType::class),
            treatedAs: $r->enum('treated_as', CustomerType::class),
            location: $r->object('location', CalculationCustomerLocation::fromReader(...)),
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
            'type' => Values::enum($this->type),
            'address' => $this->address->toArray(),
            'tax_id' => $this->taxId,
            'purchaser' => Values::enum($this->purchaser),
            'treated_as' => Values::enum($this->treatedAs),
            'location' => $this->location->toArray(),
        ]);
    }
}
