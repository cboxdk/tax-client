<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `FactType|string`.
 *
 * Generated from `#/components/schemas/Fact/properties/type` by bin/generate.php; do not edit.
 */
enum FactType: string
{
    case Boolean = 'boolean';
    case Decimal = 'decimal';
    case String = 'string';
    case Code = 'code';
}
