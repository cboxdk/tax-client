<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * `eu_sme`: the EU small-business exemption, for a seller with a `small_business`
 * registration.
 *
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `MonitoringMeasurementRegime|string`.
 *
 * Generated from `#/components/schemas/MonitoringMeasurement/properties/regime` by bin/generate.php; do not edit.
 */
enum MonitoringMeasurementRegime: string
{
    case EuOss = 'eu_oss';
    case UsNexus = 'us_nexus';
    case EuSme = 'eu_sme';
}
