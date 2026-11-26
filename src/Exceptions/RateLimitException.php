<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * Too many requests (`rate_limited`, 429). `$retryAfter` is the number of seconds
 * the API asked for, from the `Retry-After` header or `error.retry_after`. Retried
 * automatically, honoring it, up to the client's retry budget.
 */
class RateLimitException extends CboxTaxException
{
    public readonly ?int $retryAfter;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'rate_limited', ?int $httpStatus = 429, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $header = $headers['retry-after'][0] ?? null;
        $this->retryAfter = $header !== null && ctype_digit(trim($header)) ? (int) trim($header) : $this->errorInt('retry_after');
    }
}
