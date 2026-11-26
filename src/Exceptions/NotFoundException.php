<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * No such object in this environment, or no such endpoint (`not_found`, 404). Test and live never share data.
 */
class NotFoundException extends CboxTaxException {}
