<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\HealthStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Health` by bin/generate.php; do not edit.
 */
readonly class Health
{
    /**
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public HealthStatus|string $status,
        public ?string $release,
        public ?string $releasePublishedAt,
        public string $engine,
        public string $time,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Health'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            status: $r->enum('status', HealthStatus::class),
            release: $r->nullableString('release'),
            releasePublishedAt: $r->nullableString('release_published_at'),
            engine: $r->string('engine'),
            time: $r->string('time'),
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
            'object' => $this->object,
            'status' => Values::enum($this->status),
            'release' => $this->release,
            'release_published_at' => $this->releasePublishedAt,
            'engine' => $this->engine,
            'time' => $this->time,
        ]);
    }
}
