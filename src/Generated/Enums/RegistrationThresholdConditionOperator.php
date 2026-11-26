<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationThresholdConditionOperator|string`.
 *
 * Generated from `#/components/schemas/RegistrationThreshold/properties/conditions/items/properties/operator` by bin/generate.php; do not edit.
 */
enum RegistrationThresholdConditionOperator: string
{
    case Exceeds = 'exceeds';
    case AtLeast = 'at_least';
}
