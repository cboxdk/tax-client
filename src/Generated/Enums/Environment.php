<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `Environment|string`.
 *
 * Generated from `#/components/schemas/AuditEvent/properties/environment` by bin/generate.php; do not edit.
 */
enum Environment: string
{
    case Test = 'test';
    case Live = 'live';
}
