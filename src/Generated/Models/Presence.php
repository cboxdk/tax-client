<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\PresenceKind;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * A place where the seller is physically present beyond where goods ship from. In
 * a US state this is physical nexus: the seller must register there before its
 * first sale, whatever it sells. Outside the US it is recorded and does not change
 * what Cbox Tax calculates yet. `since` and `until` bound when it counts; both are
 * optional.
 *
 * Generated from `#/components/schemas/Presence` by bin/generate.php; do not edit.
 */
readonly class Presence
{
    /**
     * @param  ?string  $subdivision  Required in the US: the state, such as US-NV.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $country,
        public ?string $subdivision = null,
        public PresenceKind|string|null $kind = null,
        public ?string $since = null,
        public ?string $until = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Presence'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            country: $r->string('country'),
            subdivision: $r->nullableString('subdivision'),
            kind: $r->nullableEnum('kind', PresenceKind::class),
            since: $r->nullableString('since'),
            until: $r->nullableString('until'),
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
            'country' => $this->country,
        ];

        if ($this->subdivision !== null) {
            $out['subdivision'] = $this->subdivision;
        }

        if ($this->kind !== null) {
            $out['kind'] = Values::enum($this->kind);
        }

        if ($this->since !== null) {
            $out['since'] = $this->since;
        }

        if ($this->until !== null) {
            $out['until'] = $this->until;
        }

        return array_merge($this->raw, $out);
    }
}
