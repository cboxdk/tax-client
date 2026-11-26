<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

use Cbox\TaxClient\Generated\Enums\ErrorType;
use RuntimeException;
use Throwable;

/**
 * The one exception type every failure in this SDK extends.
 *
 * API errors carry the fields of the error body (`type`, `detail`, `param`, `docs`,
 * `request_id`) and the whole body in `$error`; the subclasses add the fields a
 * particular type is known to carry. Catch the subclass you can act on and let the
 * rest bubble up.
 */
class CboxTaxException extends RuntimeException
{
    /** The error type: an `error.type` from the API, or `connection_error` / `unexpected_response` / `webhook_signature` from the SDK. */
    public readonly string $type;

    /** A sentence for a person. Do not parse it. */
    public readonly string $detail;

    /** The field to fix, as the request wrote it (`lines[0].amount`). */
    public readonly ?string $param;

    public readonly ?string $docs;

    /** Quote this to support. From `error.request_id`, else the `Request-Id` header. */
    public readonly ?string $requestId;

    /**
     * @param  array<mixed>  $error  The `error` object of the response body, as decoded.
     * @param  array<string, list<string>>  $headers  The response headers, lower-cased.
     */
    public function __construct(
        string $detail,
        string $type = 'api_error',
        public readonly ?int $httpStatus = null,
        public readonly array $error = [],
        public readonly array $headers = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($detail, $httpStatus ?? 0, $previous);

        $this->type = $type;
        $this->detail = $detail;
        $this->param = $this->errorString('param');
        $this->docs = $this->errorString('docs');
        $this->requestId = $this->errorString('request_id') ?? ($headers['request-id'][0] ?? null);
    }

    /**
     * The type as an enum, or null for a type this SDK version does not know (or an
     * SDK-side error).
     */
    public function errorType(): ?ErrorType
    {
        return ErrorType::tryFrom($this->type);
    }

    /**
     * The `error` object exactly as the API sent it.
     *
     * @return array<mixed>
     */
    public function raw(): array
    {
        return $this->error;
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)][0] ?? null;
    }

    protected function errorString(string $key): ?string
    {
        $value = $this->error[$key] ?? null;

        return is_string($value) ? $value : null;
    }

    protected function errorInt(string $key): ?int
    {
        $value = $this->error[$key] ?? null;

        return is_int($value) ? $value : null;
    }

    protected function errorBool(string $key): ?bool
    {
        $value = $this->error[$key] ?? null;

        return is_bool($value) ? $value : null;
    }
}
