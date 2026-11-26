<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `margin_scheme`: taxed on the seller's margin. `tax` is inside `gross`, owed by
 * the seller and not shown on the invoice.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CalculationLineTreatment|string`.
 *
 * Generated from `#/components/schemas/CalculationLine/properties/treatment` by bin/generate.php; do not edit.
 */
enum CalculationLineTreatment: string
{
    case Standard = 'standard';
    case ReverseCharge = 'reverse_charge';
    case ZeroRated = 'zero_rated';
    case Exempt = 'exempt';
    case NotRegistered = 'not_registered';
    case MarketplaceFacilitated = 'marketplace_facilitated';
    case IntraCommunitySupply = 'intra_community_supply';
    case MarginScheme = 'margin_scheme';
}
