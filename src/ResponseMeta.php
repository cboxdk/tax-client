<?php

declare(strict_types=1);

namespace Cbox\TaxClient;

use Cbox\TaxClient\Http\HttpResponse;

/**
 * What the HTTP response said about itself, beside the body: the `Request-Id` to
 * quote to support, whether an idempotent write was answered from its first
 * attempt, and the API version that answered.
 *
 * Every model returned by a client method carries one in `$model->meta`; models
 * nested inside it, or built by hand, carry null.
 */
readonly class ResponseMeta
{
    /**
     * @param  array<string, list<string>>  $headers  Lower-cased header names.
     */
    public function __construct(
        public int $status = 200,
        public ?string $requestId = null,
        public bool $idempotentReplayed = false,
        public ?string $apiVersion = null,
        public array $headers = [],
    ) {}

    public static function fromResponse(HttpResponse $response): self
    {
        return new self(
            status: $response->status,
            requestId: $response->header('Request-Id'),
            idempotentReplayed: strtolower($response->header('Idempotent-Replayed') ?? '') === 'true',
            apiVersion: $response->header('Cboxtax-Version'),
            headers: $response->headers,
        );
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)][0] ?? null;
    }
}
