<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * How it came to be recorded: finalized through the API, imported from a file, or
 * read from a connected Stripe account. New sources can be added.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `TransactionSource|string`.
 *
 * Generated from `#/components/schemas/Transaction/properties/source` by bin/generate.php; do not edit.
 */
enum TransactionSource: string
{
    case Api = 'api';
    case Import = 'import';
    case Stripe = 'stripe';
}
