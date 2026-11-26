<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Models;

use Cbox\TaxClient\Generated\Enums\ImportStatus;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Cbox\TaxClient\Support\Values;

/**
 * Generated from `#/components/schemas/Import` by bin/generate.php; do not edit.
 */
readonly class Import
{
    /**
     * @param  int  $written  Rows written; the rest were already in the ledger by reference.
     * @param  list<ImportError>  $errors  The first 500 row errors.
     * @param  array<mixed>  $summary
     * @param  array<mixed>  $raw  The object exactly as decoded, including fields this SDK version does not know.
     * @param  ResponseMeta|null  $meta  The response this object came from; null when nested or built by hand.
     */
    public function __construct(
        public string $id,
        public string $object,
        public bool $livemode,
        public string $seller,
        public string $filename,
        public bool $dryRun,
        public ImportStatus|string $status,
        public int $rows,
        public int $validRows,
        public int $written,
        public array $errors,
        public array $summary,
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
        return self::fromReader(new Reader($data, 'Import'), $meta);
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
            seller: $r->string('seller'),
            filename: $r->string('filename'),
            dryRun: $r->bool('dry_run'),
            status: $r->enum('status', ImportStatus::class),
            rows: $r->int('rows'),
            validRows: $r->int('valid_rows'),
            written: $r->int('written'),
            errors: $r->list('errors', ImportError::fromReader(...)),
            summary: $r->mixedMap('summary'),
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
            'seller' => $this->seller,
            'filename' => $this->filename,
            'dry_run' => $this->dryRun,
            'status' => Values::enum($this->status),
            'rows' => $this->rows,
            'valid_rows' => $this->validRows,
            'written' => $this->written,
            'errors' => array_map(static fn (ImportError $v): array => $v->toArray(), $this->errors),
            'summary' => $this->summary,
            'completed_at' => $this->completedAt,
            'created_at' => $this->createdAt,
        ]);
    }
}
