<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `Rounding|string`.
 *
 * Generated from `#/components/schemas/Calculation/properties/rounding` by bin/generate.php; do not edit.
 */
enum Rounding: string
{
    case Line = 'line';
    case Invoice = 'invoice';
}
