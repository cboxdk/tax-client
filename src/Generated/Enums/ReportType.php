<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ReportType|string`.
 *
 * Generated from `#/components/schemas/Report/properties/type` by bin/generate.php; do not edit.
 */
enum ReportType: string
{
    case TaxByJurisdiction = 'tax_by_jurisdiction';
    case OssSummary = 'oss_summary';
    case UsSummary = 'us_summary';
}
