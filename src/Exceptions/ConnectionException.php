<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * No response at all: DNS, TLS, a refused connection, or a timeout. There is no
 * status and no request id. Retried automatically for GETs and idempotent writes.
 */
class ConnectionException extends CboxTaxException
{
    public function __construct(string $detail, ?Throwable $previous = null)
    {
        parent::__construct($detail, 'connection_error', null, [], [], $previous);
    }
}
