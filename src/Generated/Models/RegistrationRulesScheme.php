<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationScheme;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegistrationRules/properties/schemes/items` by bin/generate.php; do not edit.
 */
readonly class RegistrationRulesScheme
{
    /**
     * @param  RegistrationScheme|string  $scheme  `domestic` is an ordinary VAT/GST registration; `oss` and `ioss` the EU One-Stop Shops; `us_permit` a US state sales-tax permit and `remote_election` a state's remote-seller flat-rate program. The US schemes need a `subdivision`. `small_business` is the EU small-business exemption in a member state (the Dutch KOR): the seller charges no VAT there while its turnover stays within the state's threshold. It is not a registration to collect. Only a seller established in a member state can hold one; in a state other than its own, `number` is the identification number with the suffix `EX`. See the EU VAT guide.
     * @param  ?string  $form  The registration form, where there is one.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationScheme|string $scheme,
        public ?string $form,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationRulesScheme'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            scheme: $r->enum('scheme', RegistrationScheme::class),
            form: $r->nullableString('form'),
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
            'scheme' => Values::enum($this->scheme),
            'form' => $this->form,
        ]);
    }
}
