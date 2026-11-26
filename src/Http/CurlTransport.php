<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use Cbox\TaxClient\Exceptions\ConnectionException;
use CurlHandle;

/**
 * The default transport: plain ext-curl, no dependencies. One handle is kept and
 * reset between requests, so connections to the API are reused.
 */
class CurlTransport implements Transport
{
    private ?CurlHandle $handle = null;

    /**
     * @param  float  $connectTimeout  Seconds to establish the connection, within the request's timeout.
     * @param  array<int, mixed>  $curlOptions  Extra CURLOPT_* settings (a proxy, a CA bundle), applied last.
     */
    public function __construct(
        private readonly float $connectTimeout = 10.0,
        private readonly array $curlOptions = [],
    ) {}

    public function send(HttpRequest $request): HttpResponse
    {
        $handle = $this->handle ??= curl_init() ?: throw new ConnectionException('Could not initialise a cURL handle.');
        curl_reset($handle);

        $headers = [];
        foreach ($request->headers as $name => $value) {
            $headers[] = $name.': '.$value;
        }
        // No `Expect: 100-continue` round trip before a body.
        $headers[] = 'Expect:';

        $responseHeaders = [];
        $timeoutMs = max(1, (int) ceil($request->timeout * 1000));

        $options = [
            CURLOPT_URL => $request->url,
            CURLOPT_CUSTOMREQUEST => $request->method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => $timeoutMs,
            CURLOPT_CONNECTTIMEOUT_MS => min($timeoutMs, max(1, (int) ceil($this->connectTimeout * 1000))),
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_ENCODING => '',
            CURLOPT_HEADERFUNCTION => static function (CurlHandle $h, string $line) use (&$responseHeaders): int {
                $parts = explode(':', $line, 2);

                if (count($parts) === 2) {
                    $responseHeaders[strtolower(trim($parts[0]))][] = trim($parts[1]);
                } elseif (str_starts_with($line, 'HTTP/')) {
                    // A new status line (after a 100 Continue): start over.
                    $responseHeaders = [];
                }

                return strlen($line);
            },
        ];

        if ($request->body !== '') {
            $options[CURLOPT_POSTFIELDS] = $request->body;
        }

        curl_setopt_array($handle, $this->curlOptions + $options);

        $body = curl_exec($handle);

        if (! is_string($body)) {
            $errno = curl_errno($handle);
            $message = curl_error($handle);
            $this->handle = null;

            throw new ConnectionException(sprintf(
                '%s %s failed: %s (cURL error %d).',
                $request->method,
                $request->url,
                $message !== '' ? $message : 'no response',
                $errno,
            ));
        }

        return new HttpResponse(curl_getinfo($handle, CURLINFO_RESPONSE_CODE), $responseHeaders, $body);
    }
}
