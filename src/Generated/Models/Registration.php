<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationScheme;
use Cbox\TaxClient\Generated\Enums\RegistrationStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Registration` by bin/generate.php; do not edit.
 */
readonly class Registration
{
    /**
     * @param  RegistrationScheme|string  $scheme  `domestic` is an ordinary VAT/GST registration; `oss` and `ioss` the EU One-Stop Shops; `us_permit` a US state sales-tax permit and `remote_election` a state's remote-seller flat-rate program. The US schemes need a `subdivision`. `small_business` is the EU small-business exemption in a member state (the Dutch KOR): the seller charges no VAT there while its turnover stays within the state's threshold. It is not a registration to collect. Only a seller established in a member state can hold one; in a state other than its own, `number` is the identification number with the suffix `EX`. See the EU VAT guide.
     * @param  RegistrationStatus|string  $status  `registered` is the only one that counts as a registration. `applied` waits for the number; `not_required` is the seller's own statement that the duty does not apply.
     * @param  RegistrationVerification  $verification  What the authority said about the number. Never a reason the registration was refused.
     * @param  array<mixed>  $details  Form fields without a column of their own, such as `applied_on` and `reason`.
     * @param  list<string>  $warnings  What the seller should look at again. Nothing here was refused.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $seller,
        public string $country,
        public ?string $subdivision,
        public RegistrationScheme|string $scheme,
        public ?string $number,
        public ?string $validFrom,
        public ?string $validUntil,
        public RegistrationStatus|string $status,
        public RegistrationVerification $verification,
        public array $details,
        public array $warnings,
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
        return self::fromReader(new Reader($data, 'Registration'), $meta);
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
            seller: $r->string('seller'),
            country: $r->string('country'),
            subdivision: $r->nullableString('subdivision'),
            scheme: $r->enum('scheme', RegistrationScheme::class),
            number: $r->nullableString('number'),
            validFrom: $r->nullableString('valid_from'),
            validUntil: $r->nullableString('valid_until'),
            status: $r->enum('status', RegistrationStatus::class),
            verification: $r->object('verification', RegistrationVerification::fromReader(...)),
            details: $r->mixedMap('details'),
            warnings: $r->stringList('warnings'),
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
            'seller' => $this->seller,
            'country' => $this->country,
            'subdivision' => $this->subdivision,
            'scheme' => Values::enum($this->scheme),
            'number' => $this->number,
            'valid_from' => $this->validFrom,
            'valid_until' => $this->validUntil,
            'status' => Values::enum($this->status),
            'verification' => $this->verification->toArray(),
            'details' => $this->details,
            'warnings' => $this->warnings,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ]);
    }
}
