<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * The class of goods, which decides the invoice mention and, in some states,
 * whether the per-period method is open.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `MarginGoods|string`.
 *
 * Generated from `#/components/schemas/MarginGoods` by bin/generate.php; do not edit.
 */
enum MarginGoods: string
{
    case SecondHandGoods = 'second_hand_goods';
    case WorksOfArt = 'works_of_art';
    case CollectorsItems = 'collectors_items';
    case Antiques = 'antiques';
}
