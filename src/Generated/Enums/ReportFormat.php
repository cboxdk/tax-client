<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ReportFormat|string`.
 *
 * Generated from `#/components/schemas/Report/properties/format` by bin/generate.php; do not edit.
 */
enum ReportFormat: string
{
    case Csv = 'csv';
    case Xlsx = 'xlsx';
}
