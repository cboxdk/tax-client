<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Testing;

use Cbox\TaxClient\Exceptions\ConnectionException;
use Cbox\TaxClient\Http\HttpRequest;
use Cbox\TaxClient\Http\HttpResponse;
use Cbox\TaxClient\Http\Transport;
use Closure;
use LogicException;
use Throwable;

/**
 * A transport for tests: answers from a queue of canned responses (or throws a
 * queued exception), records every request, and makes no network call.
 *
 *     $transport = new FakeTransport;
 *     $transport->pushJson(201, ['id' => 'calc_1', ...]);
 *     $tax = new CboxTax(apiKey: 'sk_test_x', transport: $transport, sleeper: new FakeSleeper);
 *
 *     $transport->lastRequest()->json();   // what was sent
 *
 * When the queue is empty it asks the fallback responder, if one is set, and
 * otherwise fails the test with the request it could not answer.
 */
class FakeTransport implements Transport
{
    /** @var list<HttpResponse|Throwable> */
    private array $queue = [];

    /** @var list<HttpRequest> */
    private array $requests = [];

    /** @var (Closure(HttpRequest): HttpResponse)|null */
    private ?Closure $responder = null;

    public function send(HttpRequest $request): HttpResponse
    {
        $this->requests[] = $request;

        $next = array_shift($this->queue);

        if ($next === null) {
            return $this->responder !== null
                ? ($this->responder)($request)
                : throw new LogicException(sprintf('FakeTransport has no response queued for %s %s.', $request->method, $request->target()));
        }

        if ($next instanceof Throwable) {
            throw $next;
        }

        return $next;
    }

    public function push(HttpResponse|Throwable ...$responses): static
    {
        foreach ($responses as $response) {
            $this->queue[] = $response;
        }

        return $this;
    }

    /**
     * @param  array<mixed>  $body
     * @param  array<string, string|list<string>>  $headers
     */
    public function pushJson(int $status, array $body, array $headers = []): static
    {
        return $this->push(self::json($status, $body, $headers));
    }

    /**
     * An error response in the API's one error shape.
     *
     * @param  array<string, mixed>  $extra  Type-specific fields, such as `reason` or `retry_after`.
     * @param  array<string, string|list<string>>  $headers
     */
    public function pushError(int $status, string $type, string $detail = 'Something is wrong.', array $extra = [], array $headers = []): static
    {
        return $this->push(self::error($status, $type, $detail, $extra, $headers));
    }

    public function pushConnectionError(string $message = 'Connection refused'): static
    {
        return $this->push(new ConnectionException($message));
    }

    /**
     * Answers every request the queue does not, such as a stub server.
     *
     * @param  Closure(HttpRequest): HttpResponse  $responder
     */
    public function fallback(Closure $responder): static
    {
        $this->responder = $responder;

        return $this;
    }

    /**
     * @param  array<mixed>  $body
     * @param  array<string, string|list<string>>  $headers
     */
    public static function json(int $status, array $body, array $headers = []): HttpResponse
    {
        return new HttpResponse(
            $status,
            ['Content-Type' => 'application/json', 'Request-Id' => 'req_'.bin2hex(random_bytes(8)), ...$headers],
            json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
        );
    }

    /**
     * @param  array<string, mixed>  $extra
     * @param  array<string, string|list<string>>  $headers
     */
    public static function error(int $status, string $type, string $detail = 'Something is wrong.', array $extra = [], array $headers = []): HttpResponse
    {
        $requestId = 'req_'.bin2hex(random_bytes(8));

        return self::json($status, ['error' => [
            'type' => $type,
            'detail' => $detail,
            ...$extra,
            'docs' => 'https://docs.cboxtax.com/guides/errors#'.$type,
            'request_id' => $requestId,
        ]], ['Request-Id' => $requestId, ...$headers]);
    }

    /**
     * @return list<HttpRequest>
     */
    public function requests(): array
    {
        return $this->requests;
    }

    public function lastRequest(): HttpRequest
    {
        return $this->requests[array_key_last($this->requests) ?? throw new LogicException('FakeTransport has sent no request.')];
    }

    /**
     * The requests that match a predicate.
     *
     * @param  Closure(HttpRequest): bool  $matches
     * @return list<HttpRequest>
     */
    public function sent(Closure $matches): array
    {
        return array_values(array_filter($this->requests, $matches));
    }

    public function pending(): int
    {
        return count($this->queue);
    }

    /**
     * @param  Closure(HttpRequest): bool  $matches
     */
    public function assertSent(Closure $matches, int $times = 1): void
    {
        $count = count($this->sent($matches));

        if ($count !== $times) {
            throw new LogicException(sprintf('Expected %d matching request(s), %d were sent.', $times, $count));
        }
    }

    public function assertSentCount(int $count): void
    {
        if (count($this->requests) !== $count) {
            throw new LogicException(sprintf('Expected %d request(s), %d were sent.', $count, count($this->requests)));
        }
    }

    public function assertNothingPending(): void
    {
        if ($this->queue !== []) {
            throw new LogicException(sprintf('%d queued response(s) were never used.', count($this->queue)));
        }
    }
}
