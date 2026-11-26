<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * What a local answer needs, as the register states it. `state`: no local tax.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `StateCoverageLocalNeeds|string`.
 *
 * Generated from `#/components/schemas/StateCoverage/properties/local/properties/needs` by bin/generate.php; do not edit.
 */
enum StateCoverageLocalNeeds: string
{
    case State = 'state';
    case County = 'county';
    case Address = 'address';
}
