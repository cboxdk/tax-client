<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * What matched the street address.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CalculationCustomerLocationSource|string`.
 *
 * Generated from `#/components/schemas/CalculationCustomer/properties/location/properties/source` by bin/generate.php; do not edit.
 */
enum CalculationCustomerLocationSource: string
{
    case Geocodio = 'geocodio';
}
