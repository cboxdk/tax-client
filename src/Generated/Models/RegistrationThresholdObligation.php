<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/RegistrationThreshold/properties/obligations/items` by bin/generate.php; do not edit.
 */
readonly class RegistrationThresholdObligation
{
    /**
     * @param  string  $trigger  What the deadline counts from.
     * @param  ?string  $says  The law's own words.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public ?string $action,
        public string $trigger,
        public RegistrationThresholdObligationDeadline $deadline,
        public ?string $says,
        public ?string $source,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegistrationThresholdObligation'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            action: $r->nullableString('action'),
            trigger: $r->string('trigger'),
            deadline: $r->object('deadline', RegistrationThresholdObligationDeadline::fromReader(...)),
            says: $r->nullableString('says'),
            source: $r->nullableString('source'),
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
            'action' => $this->action,
            'trigger' => $this->trigger,
            'deadline' => $this->deadline->toArray(),
            'says' => $this->says,
            'source' => $this->source,
        ]);
    }
}
