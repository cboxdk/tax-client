<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * The kind of rate. `increased` is above the standard rate (a surcharge on certain
 * supplies). New kinds can be added; treat an unknown one as the rate itself says.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CalculationLineRateKind|string`.
 *
 * Generated from `#/components/schemas/CalculationLine/properties/rate_kind` by bin/generate.php; do not edit.
 */
enum CalculationLineRateKind: string
{
    case Standard = 'standard';
    case Reduced = 'reduced';
    case Zero = 'zero';
    case Exempt = 'exempt';
    case Increased = 'increased';
}
