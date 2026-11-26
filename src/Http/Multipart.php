<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use LogicException;

/**
 * A multipart/form-data body, built once.
 *
 * The API's idempotency check hashes the raw body, so a retried upload must be
 * byte-identical. The boundary is therefore derived from the idempotency key: the
 * same key always yields the same bytes, whether the retry is ours or yours.
 */
readonly class Multipart
{
    public function __construct(
        public string $body,
        public string $contentType,
    ) {}

    /**
     * @param  array<string, string>  $fields
     */
    public static function build(array $fields, string $fileField, string $filename, string $contents, string $fileType, ?string $idempotencyKey): self
    {
        $boundary = 'cboxtax-'.($idempotencyKey === null ? bin2hex(random_bytes(16)) : substr(hash('sha256', $idempotencyKey), 0, 40));

        $body = '';

        foreach ($fields as $name => $value) {
            $body .= '--'.$boundary."\r\n"
                .'Content-Disposition: form-data; name="'.self::quote($name).'"'."\r\n\r\n"
                .$value."\r\n";
        }

        $body .= '--'.$boundary."\r\n"
            .'Content-Disposition: form-data; name="'.self::quote($fileField).'"; filename="'.self::quote($filename).'"'."\r\n"
            .'Content-Type: '.$fileType."\r\n\r\n"
            .$contents."\r\n"
            .'--'.$boundary."--\r\n";

        if (substr_count($body, '--'.$boundary) !== count($fields) + 2) {
            throw new LogicException('The upload contains the multipart boundary; use a different idempotency key.');
        }

        return new self($body, 'multipart/form-data; boundary='.$boundary);
    }

    private static function quote(string $value): string
    {
        return str_replace(['"', "\r", "\n"], ['%22', '%0D', '%0A'], $value);
    }
}
