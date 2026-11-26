<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * Where the seller stands against the EU's €10,000 threshold for distance sales
 * (VAT Directive art. 59c). `unknown` taxes at the destination; staying on
 * home-country VAT has to be asserted with `below`.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `EuThreshold|string`.
 *
 * Generated from `#/components/schemas/EuThreshold` by bin/generate.php; do not edit.
 */
enum EuThreshold: string
{
    case Unknown = 'unknown';
    case Below = 'below';
    case Exceeded = 'exceeded';
}
