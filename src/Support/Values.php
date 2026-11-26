<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Support;

use BackedEnum;

/**
 * Turns typed values back into their wire form for `toArray()`.
 *
 * @internal
 */
class Values
{
    public static function enum(BackedEnum|string|null $value): int|string|null
    {
        return $value instanceof BackedEnum ? $value->value : $value;
    }
}
