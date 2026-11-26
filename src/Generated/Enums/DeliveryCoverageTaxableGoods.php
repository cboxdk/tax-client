<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `DeliveryCoverageTaxableGoods|string`.
 *
 * Generated from `#/components/schemas/DeliveryCoverage/properties/taxable_goods` by bin/generate.php; do not edit.
 */
enum DeliveryCoverageTaxableGoods: string
{
    case Taxed = 'taxed';
    case NotTaxed = 'not_taxed';
    case FactsRequired = 'facts_required';
    case Refused = 'refused';
}
