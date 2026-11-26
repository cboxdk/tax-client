<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * The tax-ID registry (`$source`: vies, hmrc, abn) could not answer right now
 * (`tax_id_unverified`, 503). Retried automatically; retry later if it persists.
 */
class TaxIdUnverifiedException extends ServiceUnavailableException
{
    public readonly ?string $source;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'tax_id_unverified', ?int $httpStatus = 503, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $this->source = $this->errorString('source');
    }
}
