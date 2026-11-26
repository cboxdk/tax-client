<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `ErrorType|string`.
 *
 * Generated from `#/components/schemas/Error/properties/error/properties/type` by bin/generate.php; do not edit.
 */
enum ErrorType: string
{
    case InvalidRequest = 'invalid_request';
    case AuthenticationRequired = 'authentication_required';
    case InvalidApiKey = 'invalid_api_key';
    case InvalidToken = 'invalid_token';
    case InsufficientScope = 'insufficient_scope';
    case NoOrganization = 'no_organization';
    case NotFound = 'not_found';
    case MethodNotAllowed = 'method_not_allowed';
    case IdempotencyConflict = 'idempotency_conflict';
    case IdempotencyInProgress = 'idempotency_in_progress';
    case ReferenceConflict = 'reference_conflict';
    case PlanLimitReached = 'plan_limit_reached';
    case Refused = 'refused';
    case RateLimited = 'rate_limited';
    case TaxIdUnverified = 'tax_id_unverified';
    case SourceUnavailable = 'source_unavailable';
    case ServiceMisconfigured = 'service_misconfigured';
    case ApiError = 'api_error';
}
