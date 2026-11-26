<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ImportedLineInvoicedTreatment|string`.
 *
 * Generated from `#/components/schemas/ImportedLine/properties/invoiced/properties/treatment` by bin/generate.php; do not edit.
 */
enum ImportedLineInvoicedTreatment: string
{
    case Standard = 'standard';
    case ReverseCharge = 'reverse_charge';
    case ZeroRated = 'zero_rated';
    case Exempt = 'exempt';
}
