<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CustomerType|string`.
 *
 * Generated from `#/components/schemas/Customer/properties/type` by bin/generate.php; do not edit.
 */
enum CustomerType: string
{
    case Business = 'business';
    case Consumer = 'consumer';
}
