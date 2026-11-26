<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `unresolved` means it cannot be decided, never that all is well.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ObligationStatus|string`.
 *
 * Generated from `#/components/schemas/Obligation/properties/status` by bin/generate.php; do not edit.
 */
enum ObligationStatus: string
{
    case None = 'none';
    case Approaching = 'approaching';
    case MustRegister = 'must_register';
    case Applied = 'applied';
    case Registered = 'registered';
    case NotRequired = 'not_required';
    case Unresolved = 'unresolved';
}
