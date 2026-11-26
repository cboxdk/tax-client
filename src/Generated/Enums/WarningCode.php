<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `WarningCode|string`.
 *
 * Generated from `#/components/schemas/Warning/properties/code` by bin/generate.php; do not edit.
 */
enum WarningCode: string
{
    case TaxIdMissing = 'tax_id_missing';
    case TaxIdInvalid = 'tax_id_invalid';
    case TaxIdUnchecked = 'tax_id_unchecked';
    case AddressNotMatched = 'address_not_matched';
    case EuThresholdUnknown = 'eu_threshold_unknown';
    case UnknownFact = 'unknown_fact';
    case PostalCodeMismatch = 'postal_code_mismatch';
    case AddressApproximated = 'address_approximated';
}
