<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `overdue`: more than 30 days late; new downloads may stop.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegisterLicenceNextReportStatus|string`.
 *
 * Generated from `#/components/schemas/RegisterLicence/properties/next_report/properties/status` by bin/generate.php; do not edit.
 */
enum RegisterLicenceNextReportStatus: string
{
    case First = 'first';
    case Due = 'due';
    case Late = 'late';
    case Overdue = 'overdue';
}
