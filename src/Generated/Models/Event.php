<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\EventType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Event` by bin/generate.php; do not edit.
 */
readonly class Event
{
    /**
     * @param  string  $apiVersion  The API version `data.object` was rendered in.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public EventType|string $type,
        public string $apiVersion,
        public EventData $data,
        public string $createdAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Event'), $meta);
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
            type: $r->enum('type', EventType::class),
            apiVersion: $r->string('api_version'),
            data: $r->object('data', EventData::fromReader(...)),
            createdAt: $r->string('created_at'),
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
            'type' => Values::enum($this->type),
            'api_version' => $this->apiVersion,
            'data' => $this->data->toArray(),
            'created_at' => $this->createdAt,
        ]);
    }
}
