<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `none`: no local tax. `postal_code`: local rates from the ZIP code. `address`:
 * from a street address only; with a ZIP alone the state rate is charged.
 * `unavailable`: local rates are not reached, and the state rate is charged.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `StateCoverageLocalStatus|string`.
 *
 * Generated from `#/components/schemas/StateCoverage/properties/local/properties/status` by bin/generate.php; do not edit.
 */
enum StateCoverageLocalStatus: string
{
    case None = 'none';
    case PostalCode = 'postal_code';
    case Address = 'address';
    case Unavailable = 'unavailable';
}
