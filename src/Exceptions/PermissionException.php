<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * The key is valid but may not do this: `insufficient_scope` (the key lacks
 * `$requiredScope`) or `no_organization` (a token with no organization). 403.
 */
class PermissionException extends CboxTaxException
{
    public readonly ?string $requiredScope;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'insufficient_scope', ?int $httpStatus = 403, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $this->requiredScope = $this->errorString('required_scope');
    }
}
