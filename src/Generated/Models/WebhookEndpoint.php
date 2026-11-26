<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * Generated from `#/components/schemas/WebhookEndpoint` by bin/generate.php; do not edit.
 */
readonly class WebhookEndpoint
{
    /**
     * @param  list<string>  $events
     * @param  ?string  $secret  Only in the response that created the endpoint.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $url,
        public ?string $description,
        public array $events,
        public bool $enabled,
        public string $createdAt,
        public string $updatedAt,
        public ?string $secret = null,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'WebhookEndpoint'), $meta);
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
            url: $r->string('url'),
            description: $r->nullableString('description'),
            events: $r->stringList('events'),
            enabled: $r->bool('enabled'),
            createdAt: $r->string('created_at'),
            updatedAt: $r->string('updated_at'),
            secret: $r->nullableString('secret'),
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
            'id' => $this->id,
            'object' => $this->object,
            'livemode' => $this->livemode,
            'url' => $this->url,
            'description' => $this->description,
            'events' => $this->events,
            'enabled' => $this->enabled,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];

        if ($this->secret !== null) {
            $out['secret'] = $this->secret;
        }

        return array_merge($this->raw, $out);
    }
}
