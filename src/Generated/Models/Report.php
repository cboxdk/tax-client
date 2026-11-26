<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\ReportFormat;
use Cbox\TaxClient\Generated\Enums\ReportStatus;
use Cbox\TaxClient\Generated\Enums\ReportType;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Report` by bin/generate.php; do not edit.
 */
readonly class Report
{
    /**
     * @param  array<mixed>  $parameters
     * @param  ?string  $downloadUrl  Valid for 15 minutes; fetch the report again for a fresh one.
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public ReportType|string $type,
        public ReportFormat|string $format,
        public array $parameters,
        public ReportStatus|string $status,
        public int $rows,
        public ?string $error,
        public ?string $downloadUrl,
        public ?string $expiresAt,
        public ?string $completedAt,
        public string $createdAt,
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @param  array<mixed>  $data  A decoded JSON object.
     */
    public static function fromArray(array $data, ?ResponseMeta $meta = null): self
    {
        return self::fromReader(new Reader($data, 'Report'), $meta);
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
            type: $r->enum('type', ReportType::class),
            format: $r->enum('format', ReportFormat::class),
            parameters: $r->mixedMap('parameters'),
            status: $r->enum('status', ReportStatus::class),
            rows: $r->int('rows'),
            error: $r->nullableString('error'),
            downloadUrl: $r->nullableString('download_url'),
            expiresAt: $r->nullableString('expires_at'),
            completedAt: $r->nullableString('completed_at'),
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
            'format' => Values::enum($this->format),
            'parameters' => $this->parameters,
            'status' => Values::enum($this->status),
            'rows' => $this->rows,
            'error' => $this->error,
            'download_url' => $this->downloadUrl,
            'expires_at' => $this->expiresAt,
            'completed_at' => $this->completedAt,
            'created_at' => $this->createdAt,
        ]);
    }
}
