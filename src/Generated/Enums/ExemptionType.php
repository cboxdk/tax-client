<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ExemptionType|string`.
 *
 * Generated from `#/components/schemas/Exemption/properties/type` by bin/generate.php; do not edit.
 */
enum ExemptionType: string
{
    case Resale = 'resale';
    case Nonprofit = 'nonprofit';
    case Government = 'government';
    case Other = 'other';
}
