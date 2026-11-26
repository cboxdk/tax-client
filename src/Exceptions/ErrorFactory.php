<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Cbox\TaxClient\Generated\Enums\ErrorType;
use Cbox\TaxClient\Http\HttpResponse;

/**
 * Turns an error response into the exception for its `error.type`. A type this SDK
 * version does not know, or a body that is not the API's error shape (a proxy's
 * HTML 502), maps by HTTP status instead, keeping the `Request-Id` header.
 *
 * @internal
 */
class ErrorFactory
{
    public static function fromResponse(HttpResponse $response): CboxTaxException
    {
        $body = $response->json();
        $error = is_array($body['error'] ?? null) ? $body['error'] : [];
        $type = is_string($error['type'] ?? null) ? $error['type'] : null;
        $detail = is_string($error['detail'] ?? null) && $error['detail'] !== ''
            ? $error['detail']
            : sprintf('The API answered HTTP %d%s.', $response->status, $type === null ? ' without an error body' : '');

        $known = $type === null ? null : ErrorType::tryFrom($type);
        $type ??= self::typeForStatus($response->status);
        $status = $response->status;
        $headers = $response->headers;

        return match ($known ?? self::fallback($status)) {
            ErrorType::InvalidRequest, ErrorType::MethodNotAllowed => new InvalidRequestException($detail, $type, $status, $error, $headers),
            ErrorType::AuthenticationRequired, ErrorType::InvalidApiKey, ErrorType::InvalidToken => new AuthenticationException($detail, $type, $status, $error, $headers),
            ErrorType::InsufficientScope, ErrorType::NoOrganization => new PermissionException($detail, $type, $status, $error, $headers),
            ErrorType::NotFound => new NotFoundException($detail, $type, $status, $error, $headers),
            ErrorType::IdempotencyConflict, ErrorType::IdempotencyInProgress => new IdempotencyException($detail, $type, $status, $error, $headers),
            ErrorType::ReferenceConflict => new ReferenceConflictException($detail, $type, $status, $error, $headers),
            ErrorType::PlanLimitReached => new PlanLimitException($detail, $type, $status, $error, $headers),
            ErrorType::Refused => new RefusedException($detail, $type, $status, $error, $headers),
            ErrorType::RateLimited => new RateLimitException($detail, $type, $status, $error, $headers),
            ErrorType::TaxIdUnverified => new TaxIdUnverifiedException($detail, $type, $status, $error, $headers),
            ErrorType::SourceUnavailable, ErrorType::ServiceMisconfigured => new ServiceUnavailableException($detail, $type, $status, $error, $headers),
            ErrorType::ApiError => new ApiException($detail, $type, $status, $error, $headers),
            null => new CboxTaxException($detail, $type, $status, $error, $headers),
        };
    }

    /**
     * The exception class a status implies when the type does not say.
     */
    private static function fallback(int $status): ?ErrorType
    {
        return match (true) {
            $status === 400, $status === 405, $status === 413, $status === 415 => ErrorType::InvalidRequest,
            $status === 401 => ErrorType::AuthenticationRequired,
            $status === 402 => ErrorType::PlanLimitReached,
            $status === 403 => ErrorType::InsufficientScope,
            $status === 404 => ErrorType::NotFound,
            $status === 409 => ErrorType::IdempotencyConflict,
            $status === 422 => ErrorType::Refused,
            $status === 429 => ErrorType::RateLimited,
            $status === 503 => ErrorType::SourceUnavailable,
            $status >= 500 => ErrorType::ApiError,
            default => null,
        };
    }

    /**
     * The `type` reported when the body has none.
     */
    private static function typeForStatus(int $status): string
    {
        return self::fallback($status)->value ?? 'api_error';
    }
}
