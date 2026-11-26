<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegisterLicenceReportStatus|string`.
 *
 * Generated from `#/components/schemas/RegisterLicenceReport/properties/status` by bin/generate.php; do not edit.
 */
enum RegisterLicenceReportStatus: string
{
    case Reported = 'reported';
    case Requested = 'requested';
}
