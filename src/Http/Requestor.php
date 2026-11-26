<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use BackedEnum;
use Cbox\TaxClient\ClientOptions;
use Cbox\TaxClient\Exceptions\CboxTaxException;
use Cbox\TaxClient\Exceptions\ConnectionException;
use Cbox\TaxClient\Exceptions\ErrorFactory;
use Cbox\TaxClient\Exceptions\IdempotencyException;
use Cbox\TaxClient\Exceptions\RateLimitException;
use Cbox\TaxClient\Exceptions\UnexpectedResponseException;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\RequestOptions;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Version;
use Closure;
use InvalidArgumentException;

/**
 * Builds a request for one operation, sends it, retries what is safe to retry, and
 * turns an error response into its exception.
 *
 * Retry rules. Only a GET, or a write carrying an `Idempotency-Key`, is retried —
 * anything else could be applied twice. It is retried on a connection failure, a
 * 429 (after `Retry-After`, capped), a 409 `idempotency_in_progress`, and any 5xx
 * except `service_misconfigured`. Never on a 4xx that the same request would get
 * again: a refusal, a validation error, a conflict.
 *
 * The request is built once and re-sent unchanged, so every attempt carries the same
 * idempotency key and the same bytes.
 *
 * @internal
 */
class Requestor
{
    public const float BACKOFF_BASE = 0.5;

    public const float BACKOFF_CAP = 8.0;

    public const int RETRY_AFTER_CAP = 60;

    private const array WRITE_METHODS = ['POST', 'PATCH', 'DELETE', 'PUT'];

    public function __construct(
        private readonly ClientOptions $options,
        private readonly Transport $transport,
        private readonly Sleeper $sleeper,
    ) {}

    /**
     * @param  array<string, string>  $path
     * @param  array<mixed>  $query
     * @param  array<mixed>|null  $json
     * @param  (Closure(string|null): Multipart)|null  $multipart  Built with the request's idempotency key.
     * @param  (Closure(HttpResponse): bool)|null  $acceptError  An error status to return rather than throw.
     */
    public function request(
        Operation $operation,
        array $path = [],
        array $query = [],
        ?array $json = null,
        ?Closure $multipart = null,
        ?RequestOptions $options = null,
        ?Closure $acceptError = null,
    ): ApiResponse {
        $options ??= new RequestOptions;
        $method = $operation->method();
        $headers = $this->headers($options);
        $key = null;

        if (in_array($method, self::WRITE_METHODS, true)) {
            $key = $options->idempotencyKey
                ?? self::find($options->headers, 'Idempotency-Key')
                ?? ($this->options->autoIdempotencyKeys ? Uuid::v4() : null);

            if ($key !== null) {
                $headers = self::with($headers, 'Idempotency-Key', $key);
            }
        }

        $body = '';

        if ($multipart !== null) {
            $part = $multipart($key);
            $body = $part->body;
            $headers = self::with($headers, 'Content-Type', $part->contentType);
        } elseif ($json !== null) {
            $body = $json === [] ? '{}' : json_encode($json, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
            $headers = self::with($headers, 'Content-Type', 'application/json');
        }

        $request = new HttpRequest(
            method: $method,
            url: rtrim($this->options->baseUrl, '/').self::path($operation, $path).self::query($query),
            headers: $headers,
            body: $body,
            timeout: $options->timeout ?? $this->options->timeout,
        );

        $retryable = $method === 'GET' || $key !== null;
        $maxRetries = max(0, $options->maxRetries ?? $this->options->maxRetries);

        for ($attempt = 0; ; $attempt++) {
            try {
                $response = $this->transport->send($request);
            } catch (ConnectionException $e) {
                if ($retryable && $attempt < $maxRetries) {
                    $this->sleeper->sleep(self::backoff($attempt));

                    continue;
                }

                throw $e;
            }

            if ($response->status < 400 || ($acceptError !== null && $acceptError($response))) {
                return self::decode($response);
            }

            $error = ErrorFactory::fromResponse($response);

            if ($retryable && $attempt < $maxRetries && self::shouldRetry($error)) {
                $this->sleeper->sleep(self::delay($error, $attempt));

                continue;
            }

            throw $error;
        }
    }

    /**
     * Exponential backoff with jitter: 0.5s, 1s, 2s, … capped at 8s, each scaled by
     * a random factor in [0.5, 1] so a crowd of clients does not retry in step.
     */
    public static function backoff(int $attempt): float
    {
        $base = min(self::BACKOFF_CAP, self::BACKOFF_BASE * (2 ** $attempt));

        return $base * (0.5 + random_int(0, 1000) / 2000);
    }

    public static function shouldRetry(CboxTaxException $error): bool
    {
        return match (true) {
            $error instanceof RateLimitException => true,
            $error instanceof IdempotencyException => $error->isInProgress(),
            default => $error->httpStatus !== null && $error->httpStatus >= 500 && $error->type !== 'service_misconfigured',
        };
    }

    private static function delay(CboxTaxException $error, int $attempt): float
    {
        if ($error instanceof RateLimitException && $error->retryAfter !== null) {
            return (float) min(max(0, $error->retryAfter), self::RETRY_AFTER_CAP);
        }

        return self::backoff($attempt);
    }

    private static function decode(HttpResponse $response): ApiResponse
    {
        $meta = ResponseMeta::fromResponse($response);
        $body = $response->json();

        if ($body === null) {
            throw new UnexpectedResponseException(
                sprintf('The API answered HTTP %d with a body that is not a JSON object.', $response->status),
                '',
                $response->status,
                $response->headers,
            );
        }

        return new ApiResponse($body, $meta);
    }

    /**
     * @return array<string, string>
     */
    private function headers(RequestOptions $options): array
    {
        $headers = [
            'Authorization' => 'Bearer '.$this->options->apiKey,
            'Accept' => 'application/json',
            'User-Agent' => sprintf('cbox-tax-php/%s PHP/%s', Version::SDK, PHP_VERSION),
            'Cboxtax-Version' => $this->options->apiVersion,
        ];

        if ($this->options->environment !== null) {
            $headers['Cboxtax-Environment'] = $this->options->environment->value;
        }

        foreach ($options->headers as $name => $value) {
            $headers = self::with($headers, $name, $value);
        }

        return $headers;
    }

    /**
     * @param  array<string, string>  $params
     */
    private static function path(Operation $operation, array $params): string
    {
        $path = $operation->path();

        foreach ($operation->pathParams() as $name) {
            $value = $params[$name] ?? '';

            if ($value === '') {
                throw new InvalidArgumentException(sprintf('%s needs a non-empty "%s".', $operation->value, $name));
            }

            $path = str_replace('{'.$name.'}', rawurlencode($value), $path);
        }

        return $path;
    }

    /**
     * @param  array<mixed>  $params
     */
    private static function query(array $params): string
    {
        $pairs = [];

        foreach ($params as $name => $value) {
            $value = match (true) {
                $value instanceof BackedEnum => (string) $value->value,
                is_bool($value) => $value ? 'true' : 'false',
                is_string($value), is_int($value), is_float($value) => (string) $value,
                $value === null => null,
                default => throw new InvalidArgumentException(sprintf('Query parameter "%s" must be a scalar or an enum, not %s.', $name, get_debug_type($value))),
            };

            if ($value !== null) {
                $pairs[] = rawurlencode((string) $name).'='.rawurlencode($value);
            }
        }

        return $pairs === [] ? '' : '?'.implode('&', $pairs);
    }

    /**
     * @param  array<string, string>  $headers
     * @return array<string, string>
     */
    private static function with(array $headers, string $name, string $value): array
    {
        foreach (array_keys($headers) as $existing) {
            if (strcasecmp($existing, $name) === 0) {
                unset($headers[$existing]);
            }
        }

        if (preg_match('/[\r\n]/', $name.$value) === 1) {
            throw new InvalidArgumentException(sprintf('Header "%s" contains a line break.', $name));
        }

        $headers[$name] = $value;

        return $headers;
    }

    /**
     * @param  array<string, string>  $headers
     */
    private static function find(array $headers, string $name): ?string
    {
        foreach ($headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return null;
    }
}
