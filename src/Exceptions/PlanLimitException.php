<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Throwable;

/**
 * The plan's allowance is used up (`plan_limit_reached`, 402). `$meter` names it.
 */
class PlanLimitException extends CboxTaxException
{
    public readonly ?string $meter;

    /**
     * @param  array<mixed>  $error
     * @param  array<string, list<string>>  $headers
     */
    public function __construct(string $detail, string $type = 'plan_limit_reached', ?int $httpStatus = 402, array $error = [], array $headers = [], ?Throwable $previous = null)
    {
        parent::__construct($detail, $type, $httpStatus, $error, $headers, $previous);

        $this->meter = $this->errorString('meter');
    }
}
