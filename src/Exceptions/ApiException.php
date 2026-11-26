<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * Something went wrong on the API side (`api_error`, 500), or a 5xx this SDK does not know. Retried automatically where that is safe.
 */
class ApiException extends CboxTaxException {}
