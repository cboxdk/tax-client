<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * Whether the seller's prices include tax, which is who pays it. Used when a
 * calculation does not send `pricing`. `exclusive`: tax is added on top, and the
 * customer pays more. `inclusive`: the price is what the customer pays and the tax
 * comes out of it, so the seller keeps less. `automatic`: inclusive for consumers
 * outside the US and Canada (EU consumer law requires tax-inclusive prices),
 * exclusive for business customers and in the US and Canada.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `TaxBehavior|string`.
 *
 * Generated from `#/components/schemas/TaxBehavior` by bin/generate.php; do not edit.
 */
enum TaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Automatic = 'automatic';
}
