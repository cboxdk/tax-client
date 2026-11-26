<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegisterLicenceReportKind;
use Cbox\TaxClient\Generated\Enums\RegisterLicenceReportStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegisterLicenceReport` by bin/generate.php; do not edit.
 */
readonly class RegisterLicenceReport
{
    /**
     * @param  RegisterLicenceReportKind|string  $kind  `requested`: Cbox asked for it outside the month.
     * @param  list<RegisterLicenceSeller>|null  $sellerList
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public RegisterLicenceReportKind|string $kind,
        public string $period,
        public RegisterLicenceReportStatus|string $status,
        public ?int $sellers,
        public ?array $sellerList,
        public ?string $note,
        public ?string $dueOn,
        public ?string $requestedAt,
        public ?string $reportedAt,
        public ?RegisterLicenceReportReportedBy $reportedBy,
        public string $createdAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegisterLicenceReport'), $meta);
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
            kind: $r->enum('kind', RegisterLicenceReportKind::class),
            period: $r->string('period'),
            status: $r->enum('status', RegisterLicenceReportStatus::class),
            sellers: $r->nullableInt('sellers'),
            sellerList: $r->nullableList('seller_list', RegisterLicenceSeller::fromReader(...)),
            note: $r->nullableString('note'),
            dueOn: $r->nullableString('due_on'),
            requestedAt: $r->nullableString('requested_at'),
            reportedAt: $r->nullableString('reported_at'),
            reportedBy: $r->nullableObject('reported_by', RegisterLicenceReportReportedBy::fromReader(...)),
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
            'kind' => Values::enum($this->kind),
            'period' => $this->period,
            'status' => Values::enum($this->status),
            'sellers' => $this->sellers,
            'seller_list' => $this->sellerList === null ? null : array_map(static fn (RegisterLicenceSeller $v): array => $v->toArray(), $this->sellerList),
            'note' => $this->note,
            'due_on' => $this->dueOn,
            'requested_at' => $this->requestedAt,
            'reported_at' => $this->reportedAt,
            'reported_by' => $this->reportedBy?->toArray(),
            'created_at' => $this->createdAt,
        ]);
    }
}
