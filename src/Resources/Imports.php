<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Import;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Http\Multipart;
use Cbox\TaxClient\RequestOptions;
use InvalidArgumentException;

/**
 * Imports of historical sales from a CSV, so threshold monitoring counts what was
 * sold before Cbox Tax. Processed in the background: create, then retrieve until
 * the status is `completed` (or `invalid`/`failed`, with row errors).
 */
class Imports extends ApiResource
{
    /**
     * Upload a CSV of up to 100,000 rows. Pass the file as a path (`file`) or as its
     * contents (`contents`, with a `filename`). The body is built once, so a retry
     * sends the same bytes under the same idempotency key.
     *
     * @param  array{seller: string, file?: string, contents?: string, filename?: string, dry_run?: bool}  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Import
    {
        [$contents, $filename] = self::file($params);

        $fields = ['seller' => $params['seller']];

        if (isset($params['dry_run'])) {
            // The API reads booleans the way a form does: "1" or "0".
            $fields['dry_run'] = $params['dry_run'] ? '1' : '0';
        }

        $response = $this->requestor->request(
            Operation::CreateImport,
            multipart: static fn (?string $key): Multipart => Multipart::build($fields, 'file', $filename, $contents, 'text/csv', $key),
            options: $options,
        );

        return Import::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Import
    {
        $response = $this->call(Operation::GetImport, ['import' => $id], options: $options);

        return Import::fromArray($response->body, $response->meta);
    }

    /**
     * @param  array{seller: string, file?: string, contents?: string, filename?: string, dry_run?: bool}  $params
     * @return array{0: string, 1: string}
     */
    private static function file(array $params): array
    {
        if (isset($params['contents'])) {
            return [$params['contents'], $params['filename'] ?? 'import.csv'];
        }

        $path = $params['file'] ?? throw new InvalidArgumentException('An import needs a `file` path or `contents`.');

        if (! is_file($path) || ! is_readable($path)) {
            throw new InvalidArgumentException(sprintf('Cannot read the import file "%s".', $path));
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new InvalidArgumentException(sprintf('Cannot read the import file "%s".', $path));
        }

        return [$contents, $params['filename'] ?? basename($path)];
    }
}
