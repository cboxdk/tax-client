<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ReportStatus|string`.
 *
 * Generated from `#/components/schemas/Report/properties/status` by bin/generate.php; do not edit.
 */
enum ReportStatus: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Failed = 'failed';
}
