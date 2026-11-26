<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `StateCoverageGapCode|string`.
 *
 * Generated from `#/components/schemas/StateCoverage/properties/gaps/items/properties/code` by bin/generate.php; do not edit.
 */
enum StateCoverageGapCode: string
{
    case NoStateSalesTax = 'no_state_sales_tax';
    case LocalNeedsAddress = 'local_needs_address';
    case LocalUnavailable = 'local_unavailable';
    case DeliveryFactsRequired = 'delivery_facts_required';
    case DeliveryRefused = 'delivery_refused';
}
