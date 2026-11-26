<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationRulesCoverageStatus|string`.
 *
 * Generated from `#/components/schemas/RegistrationRules/properties/coverage/properties/status` by bin/generate.php; do not edit.
 */
enum RegistrationRulesCoverageStatus: string
{
    case Read = 'read';
    case Partial = 'partial';
    case NotRead = 'not_read';
}
