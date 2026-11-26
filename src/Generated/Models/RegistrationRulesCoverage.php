<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegistrationRulesCoverageStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegistrationRules/properties/coverage` by bin/generate.php; do not edit.
 */
readonly class RegistrationRulesCoverage
{
    /**
     * @param  list<string>  $missing  Cases known to be missing from the register.
     * @param  ?string  $note  Why there are no triggers where that is the answer, such as a state with no general sales tax.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegistrationRulesCoverageStatus|string $status,
        public array $missing,
        public ?string $note,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationRulesCoverage'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            status: $r->enum('status', RegistrationRulesCoverageStatus::class),
            missing: $r->stringList('missing'),
            note: $r->nullableString('note'),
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
            'missing' => $this->missing,
            'note' => $this->note,
        ]);
    }
}
