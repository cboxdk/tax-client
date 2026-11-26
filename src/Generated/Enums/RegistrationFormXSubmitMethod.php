<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `RegistrationFormXSubmitMethod|string`.
 *
 * Generated from `#/components/schemas/RegistrationForm/properties/x-submit/properties/method` by bin/generate.php; do not edit.
 */
enum RegistrationFormXSubmitMethod: string
{
    case POST = 'POST';
    case PATCH = 'PATCH';
}
