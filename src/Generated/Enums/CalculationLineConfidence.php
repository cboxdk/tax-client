<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CalculationLineConfidence|string`.
 *
 * Generated from `#/components/schemas/CalculationLine/properties/confidence` by bin/generate.php; do not edit.
 */
enum CalculationLineConfidence: string
{
    case Authoritative = 'authoritative';
    case Derived = 'derived';
    case LowConfidence = 'low_confidence';
}
