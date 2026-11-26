<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * What makes the seller physically present in a place. `office`: an office, shop
 * or other place of business. `staff`: employees or agents working there.
 * `inventory`: the seller's own warehouse or stock. `inventory_held_by_others`:
 * stock stored by someone else, such as a fulfilment centre or a marketplace's
 * warehouse. `other`: anything else the seller counts as presence.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `PresenceKind|string`.
 *
 * Generated from `#/components/schemas/PresenceKind` by bin/generate.php; do not edit.
 */
enum PresenceKind: string
{
    case Office = 'office';
    case Staff = 'staff';
    case Inventory = 'inventory';
    case InventoryHeldByOthers = 'inventory_held_by_others';
    case Other = 'other';
}
