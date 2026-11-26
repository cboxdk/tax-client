<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * The API key or token was missing, unknown, revoked or expired: `authentication_required`, `invalid_api_key`, `invalid_token` (401).
 */
class AuthenticationException extends CboxTaxException {}
