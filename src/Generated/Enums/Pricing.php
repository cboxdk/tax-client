<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `Pricing|string`.
 *
 * Generated from `#/components/schemas/Calculation/properties/pricing` by bin/generate.php; do not edit.
 */
enum Pricing: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
