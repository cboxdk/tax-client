<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `address`: the street address was matched (rooftop). `postal_code`: local rates
 * read from the postcode, which in the US can span more than one city.
 * `subdivision`: the state or province only, without any local share. `country`:
 * all a national VAT or GST needs.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `CalculationCustomerLocationPrecision|string`.
 *
 * Generated from `#/components/schemas/CalculationCustomer/properties/location/properties/precision` by bin/generate.php; do not edit.
 */
enum CalculationCustomerLocationPrecision: string
{
    case Address = 'address';
    case PostalCode = 'postal_code';
    case Subdivision = 'subdivision';
    case Country = 'country';
}
