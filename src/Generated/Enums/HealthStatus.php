<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `HealthStatus|string`.
 *
 * Generated from `#/components/schemas/Health/properties/status` by bin/generate.php; do not edit.
 */
enum HealthStatus: string
{
    case Ok = 'ok';
    case Unavailable = 'unavailable';
}
