<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

/**
 * One HTTP request, fully built: what a Transport sends as-is. It is built once per
 * call and re-sent unchanged on every retry, so an idempotent write carries the same
 * key and the same bytes each time.
 */
readonly class HttpRequest
{
    /**
     * @param  array<string, string>  $headers
     */
    public function __construct(
        public string $method = 'GET',
        public string $url = '',
        public array $headers = [],
        public string $body = '',
        public float $timeout = 60.0,
    ) {}

    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return null;
    }

    /**
     * The path and query, without scheme and host.
     */
    public function target(): string
    {
        $path = parse_url($this->url, PHP_URL_PATH);
        $query = parse_url($this->url, PHP_URL_QUERY);

        return (is_string($path) ? $path : '/').(is_string($query) ? '?'.$query : '');
    }

    /**
     * The decoded query string.
     *
     * @return array<mixed>
     */
    public function query(): array
    {
        $query = parse_url($this->url, PHP_URL_QUERY);
        parse_str(is_string($query) ? $query : '', $out);

        return $out;
    }

    /**
     * The JSON body, decoded; empty when there is none or it is not JSON.
     *
     * @return array<mixed>
     */
    public function json(): array
    {
        $decoded = json_decode($this->body, true);

        return is_array($decoded) ? $decoded : [];
    }
}
