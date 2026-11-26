<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `requested`: Cbox asked for it outside the month.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegisterLicenceReportKind|string`.
 *
 * Generated from `#/components/schemas/RegisterLicenceReport/properties/kind` by bin/generate.php; do not edit.
 */
enum RegisterLicenceReportKind: string
{
    case Monthly = 'monthly';
    case Requested = 'requested';
}
