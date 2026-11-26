<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * 409 `reference_conflict`: the invoice reference already belongs to a transaction, or
 * the calculation was already finalized under another reference. Never retried. After a
 * timeout, fetch `$transaction`: the first attempt went through.
 */
class ReferenceConflictException extends CboxTaxException
{
    /** The transaction that already has the reference, or that the calculation became. */
    public readonly ?string $transaction;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'reference_conflict', ?int $httpStatus = 409, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $this->transaction = $this->errorString('transaction');
    }
}
