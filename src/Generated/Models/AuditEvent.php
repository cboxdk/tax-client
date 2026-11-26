<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\Environment;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/AuditEvent` by bin/generate.php; do not edit.
 */
readonly class AuditEvent
{
    /**
     * @param  array<mixed>  $changes
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public Environment|string|null $environment,
        public AuditEventActor $actor,
        public string $action,
        public ?string $objectType,
        public ?string $objectId,
        public array $changes,
        public ?string $ip,
        public string $createdAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'AuditEvent'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            id: $r->string('id'),
            object: $r->string('object'),
            environment: $r->nullableEnum('environment', Environment::class),
            actor: $r->object('actor', AuditEventActor::fromReader(...)),
            action: $r->string('action'),
            objectType: $r->nullableString('object_type'),
            objectId: $r->nullableString('object_id'),
            changes: $r->mixedMap('changes'),
            ip: $r->nullableString('ip'),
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
            'environment' => Values::enum($this->environment),
            'actor' => $this->actor->toArray(),
            'action' => $this->action,
            'object_type' => $this->objectType,
            'object_id' => $this->objectId,
            'changes' => $this->changes,
            'ip' => $this->ip,
            'created_at' => $this->createdAt,
        ]);
    }
}
