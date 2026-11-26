<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * The request was malformed or failed validation (`invalid_request`, 400), or used a method the endpoint does not take (`method_not_allowed`, 405). Fix the request; retrying it unchanged will not help. `$param` names the field.
 */
class InvalidRequestException extends CboxTaxException {}
