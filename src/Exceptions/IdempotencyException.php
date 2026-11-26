<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * 409. `idempotency_in_progress`: the first request with this key is still running;
 * retried automatically. `idempotency_conflict`: the key was used with a different
 * body; never retried.
 */
class IdempotencyException extends CboxTaxException
{
    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'idempotency_conflict', ?int $httpStatus = 409, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);
    }

    public function isInProgress(): bool
    {
        return $this->type === 'idempotency_in_progress';
    }

    public function isConflict(): bool
    {
        return $this->type === 'idempotency_conflict';
    }
}
