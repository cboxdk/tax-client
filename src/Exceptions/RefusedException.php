<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * The API declined to guess (`refused`, 422). Not a failure: it names the one piece
 * of information that would answer it. `$reason` is a stable code, `$remedy` the
 * step to take, `$callerCanClose` whether that step is yours, and `$param` the
 * field. Never retried: the same request gets the same refusal.
 */
class RefusedException extends CboxTaxException
{
    public readonly ?string $reason;

    public readonly ?string $remedy;

    public readonly ?bool $callerCanClose;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'refused', ?int $httpStatus = 422, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $this->reason = $this->errorString('reason');
        $this->remedy = $this->errorString('remedy');
        $this->callerCanClose = $this->errorBool('caller_can_close');
    }
}
