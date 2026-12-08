<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * An amount a place charges beside the price, its own line on the invoice: a
 * deposit (Danish pant, German Pfand), a carrier-bag levy, a single-use plastic
 * levy. Not part of the line's net, tax or gross. A return pays it back as a
 * negative amount.
 *
 * Generated from `#/components/schemas/Charge` by bin/generate.php; do not edit.
 */
readonly class Charge
{
    /**
     * @param  string  $code  Stable key: the country code and the charge, such as `dk_deposit`, `ie_carrier_bag_levy`, `pl_single_use_plastic_levy`.
     * @param  string  $name  What the invoice calls it.
     * @param  string  $amount  A decimal string in the currency's decimals.
     * @param  ?string  $includedTax  The VAT inside `amount`, where the place counts the charge in the taxable amount. Null where it carries none or the register does not say.
     * @param  bool  $passedToBuyer  False when the seller must bear it and may not bill it on.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $code,
        public string $name,
        public string $amount,
        public ?string $includedTax,
        public bool $passedToBuyer,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Charge'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            code: $r->string('code'),
            name: $r->string('name'),
            amount: $r->string('amount'),
            includedTax: $r->nullableString('included_tax'),
            passedToBuyer: $r->bool('passed_to_buyer'),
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
            'code' => $this->code,
            'name' => $this->name,
            'amount' => $this->amount,
            'included_tax' => $this->includedTax,
            'passed_to_buyer' => $this->passedToBuyer,
        ]);
    }
}
