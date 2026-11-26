<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `domestic` is an ordinary VAT/GST registration; `oss` and `ioss` the EU One-Stop
 * Shops; `us_permit` a US state sales-tax permit and `remote_election` a state's
 * remote-seller flat-rate program. The US schemes need a `subdivision`.
 *
 * `small_business` is the EU small-business exemption in a member state (the Dutch
 * KOR): the seller charges no VAT there while its turnover stays within the
 * state's threshold. It is not a registration to collect. Only a seller
 * established in a member state can hold one; in a state other than its own,
 * `number` is the identification number with the suffix `EX`. See the EU VAT
 * guide.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationScheme|string`.
 *
 * Generated from `#/components/schemas/RegistrationScheme` by bin/generate.php; do not edit.
 */
enum RegistrationScheme: string
{
    case Domestic = 'domestic';
    case Oss = 'oss';
    case Ioss = 'ioss';
    case UsPermit = 'us_permit';
    case RemoteElection = 'remote_election';
    case SmallBusiness = 'small_business';
}
