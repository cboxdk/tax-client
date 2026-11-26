<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationVerificationStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * What the authority said about the number. Never a reason the registration was
 * refused.
 *
 * Generated from `#/components/schemas/Registration/properties/verification` by bin/generate.php; do not edit.
 */
readonly class RegistrationVerification
{
    /**
     * @param  RegistrationVerificationStatus|string  $status  `unverified`: the authority could not answer; checked again every hour. `not_found`: the authority does not know the number, usually a typo; it is kept as given.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationVerificationStatus|string $status,
        public ?string $source,
        public ?string $checkedAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationVerification'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            status: $r->enum('status', RegistrationVerificationStatus::class),
            source: $r->nullableString('source'),
            checkedAt: $r->nullableString('checked_at'),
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
            'status' => Values::enum($this->status),
            'source' => $this->source,
            'checked_at' => $this->checkedAt,
        ]);
    }
}
