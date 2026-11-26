<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `individual`: the VAT is computed on this sale's own margin. `global`: on the
 * return period's sales less its purchases (the Dutch globalisatieregeling, the
 * German Gesamtdifferenz, UK global accounting), so one sale has no VAT figure.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `MarginMethod|string`.
 *
 * Generated from `#/components/schemas/MarginMethod` by bin/generate.php; do not edit.
 */
enum MarginMethod: string
{
    case Individual = 'individual';
    case Global = 'global';
}
