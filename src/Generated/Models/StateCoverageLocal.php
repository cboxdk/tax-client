<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\StateCoverageLocalNeeds;
use Cbox\TaxClient\Generated\Enums\StateCoverageLocalStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/StateCoverage/properties/local` by bin/generate.php; do not edit.
 */
readonly class StateCoverageLocal
{
    /**
     * @param  StateCoverageLocalNeeds|string|null  $needs  What a local answer needs, as the register states it. `state`: no local tax.
     * @param  list<string>  $boundaries  The local boundary layers the release publishes for the state: `zip`, `street`, `geometry`, `overlay`.
     * @param  StateCoverageLocalStatus|string  $status  `none`: no local tax. `postal_code`: local rates from the ZIP code. `address`: from a street address only; with a ZIP alone the state rate is charged. `unavailable`: local rates are not reached, and the state rate is charged.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public StateCoverageLocalNeeds|string|null $needs,
        public array $boundaries,
        public StateCoverageLocalStatus|string $status,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'StateCoverageLocal'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            needs: $r->nullableEnum('needs', StateCoverageLocalNeeds::class),
            boundaries: $r->stringList('boundaries'),
            status: $r->enum('status', StateCoverageLocalStatus::class),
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
            'needs' => Values::enum($this->needs),
            'boundaries' => $this->boundaries,
            'status' => Values::enum($this->status),
        ]);
    }
}
