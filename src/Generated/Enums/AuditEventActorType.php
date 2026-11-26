<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `AuditEventActorType|string`.
 *
 * Generated from `#/components/schemas/AuditEvent/properties/actor/properties/type` by bin/generate.php; do not edit.
 */
enum AuditEventActorType: string
{
    case User = 'user';
    case ApiKey = 'api_key';
    case Token = 'token';
    case System = 'system';
}
