<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\RegisterLicenceNextReportKind;
use Cbox\TaxClient\Generated\Enums\RegisterLicenceNextReportStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/RegisterLicence/properties/next_report` by bin/generate.php; do not edit.
 */
readonly class RegisterLicenceNextReport
{
    /**
     * @param  ?string  $dueOn  Null for the first report, owed as soon as register access starts.
     * @param  RegisterLicenceNextReportStatus|string  $status  `overdue`: more than 30 days late; new downloads may stop.
     * @param  ?string  $request  The id of the report Cbox asked for, when this is one.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public RegisterLicenceNextReportKind|string $kind,
        public string $period,
        public ?string $dueOn,
        public RegisterLicenceNextReportStatus|string $status,
        public ?string $downloadsMayStopOn,
        public ?string $request,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'RegisterLicenceNextReport'), $meta);
    }

    /**
     * @internal
     */
    public static function fromReader(Reader $r, ?ResponseMeta $meta = null): self
    {
        return new self(
            kind: $r->enum('kind', RegisterLicenceNextReportKind::class),
            period: $r->string('period'),
            dueOn: $r->nullableString('due_on'),
            status: $r->enum('status', RegisterLicenceNextReportStatus::class),
            downloadsMayStopOn: $r->nullableString('downloads_may_stop_on'),
            request: $r->nullableString('request'),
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
            'kind' => Values::enum($this->kind),
            'period' => $this->period,
            'due_on' => $this->dueOn,
            'status' => Values::enum($this->status),
            'downloads_may_stop_on' => $this->downloadsMayStopOn,
            'request' => $this->request,
        ]);
    }
}
