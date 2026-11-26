<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ObligationTrigger|string`.
 *
 * Generated from `#/components/schemas/Obligation/properties/trigger` by bin/generate.php; do not edit.
 */
enum ObligationTrigger: string
{
    case Presence = 'presence';
    case Threshold = 'threshold';
    case FirstSale = 'first_sale';
}
