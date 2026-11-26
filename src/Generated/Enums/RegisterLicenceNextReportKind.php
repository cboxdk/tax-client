<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegisterLicenceNextReportKind|string`.
 *
 * Generated from `#/components/schemas/RegisterLicence/properties/next_report/properties/kind` by bin/generate.php; do not edit.
 */
enum RegisterLicenceNextReportKind: string
{
    case First = 'first';
    case Monthly = 'monthly';
    case Requested = 'requested';
}
