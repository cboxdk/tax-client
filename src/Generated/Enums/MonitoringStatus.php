<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `unknown` means it cannot be measured (a missing exchange rate, no threshold),
 * never that all is well.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `MonitoringStatus|string`.
 *
 * Generated from `#/components/schemas/MonitoringStatus` by bin/generate.php; do not edit.
 */
enum MonitoringStatus: string
{
    case Below = 'below';
    case Approaching = 'approaching';
    case Exceeded = 'exceeded';
    case Registered = 'registered';
    case Unknown = 'unknown';
    case NotApplicable = 'not_applicable';
}
