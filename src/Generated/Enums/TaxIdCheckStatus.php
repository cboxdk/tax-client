<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `unchecked`: no registry exists for the country here; the number is kept as
 * given.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `TaxIdCheckStatus|string`.
 *
 * Generated from `#/components/schemas/TaxIdCheck/properties/status` by bin/generate.php; do not edit.
 */
enum TaxIdCheckStatus: string
{
    case Valid = 'valid';
    case Invalid = 'invalid';
    case Unverified = 'unverified';
    case Unchecked = 'unchecked';
}
