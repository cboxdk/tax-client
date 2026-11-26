<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `unverified`: the authority could not answer; checked again every hour.
 * `not_found`: the authority does not know the number, usually a typo; it is kept
 * as given.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationVerificationStatus|string`.
 *
 * Generated from `#/components/schemas/Registration/properties/verification/properties/status` by bin/generate.php; do not edit.
 */
enum RegistrationVerificationStatus: string
{
    case Verified = 'verified';
    case Unverified = 'unverified';
    case NotFound = 'not_found';
    case NotChecked = 'not_checked';
}
