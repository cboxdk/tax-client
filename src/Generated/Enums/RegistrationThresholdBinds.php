<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationThresholdBinds|string`.
 *
 * Generated from `#/components/schemas/RegistrationThreshold/properties/binds` by bin/generate.php; do not edit.
 */
enum RegistrationThresholdBinds: string
{
    case RemoteSeller = 'remote_seller';
    case EstablishedBusiness = 'established_business';
    case MarketplaceFacilitator = 'marketplace_facilitator';
}
