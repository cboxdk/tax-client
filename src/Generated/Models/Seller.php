<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\EuThreshold;
use Cbox\TaxClient\Generated\Enums\TaxBehavior;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Seller` by bin/generate.php; do not edit.
 */
readonly class Seller
{
    /**
     * @param  TaxBehavior|string  $taxBehavior  Whether the seller's prices include tax, which is who pays it. Used when a calculation does not send `pricing`. `exclusive`: tax is added on top, and the customer pays more. `inclusive`: the price is what the customer pays and the tax comes out of it, so the seller keeps less. `automatic`: inclusive for consumers outside the US and Canada (EU consumer law requires tax-inclusive prices), exclusive for business customers and in the US and Canada.
     * @param  EuThreshold|string  $euThreshold  Where the seller stands against the EU's €10,000 threshold for distance sales (VAT Directive art. 59c). `unknown` taxes at the destination; staying on home-country VAT has to be asserted with `below`.
     * @param  list<ShipFrom>  $shipFrom
     * @param  list<Presence>  $presence
     * @param  array<string>  $metadata
     * @param  list<EuThresholdDeclaration>|null  $euThresholdHistory  Dated declarations, oldest first. Empty means the existing eu_threshold is undated; otherwise eu_threshold is the current status.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $name,
        public string $country,
        public ?string $taxId,
        public string $defaultCurrency,
        public TaxBehavior|string $taxBehavior,
        public EuThreshold|string $euThreshold,
        public array $shipFrom,
        public array $presence,
        public array $metadata,
        public string $createdAt,
        public string $updatedAt,
        public ?array $euThresholdHistory = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Seller'), $meta);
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
            name: $r->string('name'),
            country: $r->string('country'),
            taxId: $r->nullableString('tax_id'),
            defaultCurrency: $r->string('default_currency'),
            taxBehavior: $r->enum('tax_behavior', TaxBehavior::class),
            euThreshold: $r->enum('eu_threshold', EuThreshold::class),
            shipFrom: $r->list('ship_from', ShipFrom::fromReader(...)),
            presence: $r->list('presence', Presence::fromReader(...)),
            metadata: $r->stringMap('metadata'),
            createdAt: $r->string('created_at'),
            updatedAt: $r->string('updated_at'),
            euThresholdHistory: $r->nullableList('eu_threshold_history', EuThresholdDeclaration::fromReader(...)),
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
            'id' => $this->id,
            'object' => $this->object,
            'livemode' => $this->livemode,
            'name' => $this->name,
            'country' => $this->country,
            'tax_id' => $this->taxId,
            'default_currency' => $this->defaultCurrency,
            'tax_behavior' => Values::enum($this->taxBehavior),
            'eu_threshold' => Values::enum($this->euThreshold),
            'ship_from' => array_map(static fn (ShipFrom $v): array => $v->toArray(), $this->shipFrom),
            'presence' => array_map(static fn (Presence $v): array => $v->toArray(), $this->presence),
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];

        if ($this->euThresholdHistory !== null) {
            $out['eu_threshold_history'] = array_map(static fn (EuThresholdDeclaration $v): array => $v->toArray(), $this->euThresholdHistory);
        }

        return array_merge($this->raw, $out);
    }
}
