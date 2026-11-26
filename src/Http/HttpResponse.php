<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

/**
 * One HTTP response as a Transport received it.
 */
readonly class HttpResponse
{
    /** @var array<string, list<string>> */
    public array $headers;

    /**
     * @param  array<string, string|list<string>>  $headers  Any case; stored lower-cased.
     */
    public function __construct(
        public int $status = 200,
        array $headers = [],
        public string $body = '',
    ) {
        $normalized = [];

        foreach ($headers as $name => $value) {
            foreach (is_array($value) ? $value : [$value] as $line) {
                $normalized[strtolower($name)][] = $line;
            }
        }

        $this->headers = $normalized;
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)][0] ?? null;
    }

    /**
     * The body decoded as a JSON object, or null when it is not one.
     *
     * @return array<mixed>|null
     */
    public function json(): ?array
    {
        if ($this->body === '') {
            return null;
        }

        $decoded = json_decode($this->body, true);

        return is_array($decoded) ? $decoded : null;
    }
}
