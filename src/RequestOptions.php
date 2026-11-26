<?php

declare(strict_types=1);

namespace Cbox\TaxClient;

/**
 * Per-call overrides, passed as the last argument of any client method.
 *
 *     $client->calculations->create($params, new RequestOptions(idempotencyKey: 'order-42'));
 */
readonly class RequestOptions
{
    /**
     * @param  string|null  $idempotencyKey  Sent on POST/PATCH/DELETE; overrides the generated one. Reuse it to retry a write safely across processes.
     * @param  float|null  $timeout  Seconds for this call, instead of the client's.
     * @param  int|null  $maxRetries  Retries for this call, instead of the client's.
     * @param  array<string, string>  $headers  Extra headers; they win over the SDK's own.
     */
    public function __construct(
        public ?string $idempotencyKey = null,
        public ?float $timeout = null,
        public ?int $maxRetries = null,
        public array $headers = [],
    ) {}
}
