<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\ObligationStatus;
use Cbox\TaxClient\Generated\Enums\ObligationTrigger;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Obligation` by bin/generate.php; do not edit.
 */
readonly class Obligation
{
    /**
     * @param  ObligationStatus|string  $status  `unresolved` means it cannot be decided, never that all is well.
     * @param  list<ObligationDue>  $due
     * @param  list<string>  $schemes
     * @param  ?string  $form  The seller's own registration form for this jurisdiction, filled in with what is known.
     * @param  list<string>  $caveats
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $object,
        public string $seller,
        public string $jurisdiction,
        public string $asOf,
        public ?string $release,
        public ObligationStatus|string $status,
        public ObligationTrigger|string|null $trigger,
        public string $reason,
        public ?ObligationMeasured $measured,
        public array $due,
        public array $schemes,
        public ?string $form,
        public array $caveats,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Obligation'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            object: $r->string('object'),
            seller: $r->string('seller'),
            jurisdiction: $r->string('jurisdiction'),
            asOf: $r->string('as_of'),
            release: $r->nullableString('release'),
            status: $r->enum('status', ObligationStatus::class),
            trigger: $r->nullableEnum('trigger', ObligationTrigger::class),
            reason: $r->string('reason'),
            measured: $r->nullableObject('measured', ObligationMeasured::fromReader(...)),
            due: $r->list('due', ObligationDue::fromReader(...)),
            schemes: $r->stringList('schemes'),
            form: $r->nullableString('form'),
            caveats: $r->stringList('caveats'),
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
            'seller' => $this->seller,
            'jurisdiction' => $this->jurisdiction,
            'as_of' => $this->asOf,
            'release' => $this->release,
            'status' => Values::enum($this->status),
            'trigger' => Values::enum($this->trigger),
            'reason' => $this->reason,
            'measured' => $this->measured?->toArray(),
            'due' => array_map(static fn (ObligationDue $v): array => $v->toArray(), $this->due),
            'schemes' => $this->schemes,
            'form' => $this->form,
            'caveats' => $this->caveats,
        ]);
    }
}
