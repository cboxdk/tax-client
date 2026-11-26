<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `registered` is the only one that counts as a registration. `applied` waits for
 * the number; `not_required` is the seller's own statement that the duty does not
 * apply.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationStatus|string`.
 *
 * Generated from `#/components/schemas/RegistrationStatus` by bin/generate.php; do not edit.
 */
enum RegistrationStatus: string
{
    case Registered = 'registered';
    case Applied = 'applied';
    case NotRequired = 'not_required';
}
