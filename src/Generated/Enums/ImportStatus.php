<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ImportStatus|string`.
 *
 * Generated from `#/components/schemas/Import/properties/status` by bin/generate.php; do not edit.
 */
enum ImportStatus: string
{
    case Queued = 'queued';
    case Validating = 'validating';
    case Invalid = 'invalid';
    case Validated = 'validated';
    case Writing = 'writing';
    case Completed = 'completed';
    case Failed = 'failed';
}
