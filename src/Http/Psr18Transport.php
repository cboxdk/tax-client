<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use Cbox\TaxClient\Exceptions\ConnectionException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Sends requests through any PSR-18 client (Guzzle, Symfony HttpClient, …), for
 * apps that already configure one with proxies, middleware or tracing.
 *
 *     new CboxTax(apiKey: $key, transport: new Psr18Transport($client, $factory, $factory));
 *
 * PSR-18 has no per-request timeout: configure it on the client. Needs the
 * psr/http-client and psr/http-factory packages, which any PSR-18 client brings.
 */
class Psr18Transport implements Transport
{
    public function __construct(
        private readonly ClientInterface $client,
        private readonly RequestFactoryInterface $requestFactory,
        private readonly StreamFactoryInterface $streamFactory,
    ) {}

    public function send(HttpRequest $request): HttpResponse
    {
        $psrRequest = $this->requestFactory->createRequest($request->method, $request->url);

        foreach ($request->headers as $name => $value) {
            $psrRequest = $psrRequest->withHeader($name, $value);
        }

        if ($request->body !== '') {
            $psrRequest = $psrRequest->withBody($this->streamFactory->createStream($request->body));
        }

        try {
            $response = $this->client->sendRequest($psrRequest);
        } catch (ClientExceptionInterface $e) {
            throw new ConnectionException(sprintf('%s %s failed: %s', $request->method, $request->url, $e->getMessage()), $e);
        }

        $headers = [];
        foreach ($response->getHeaders() as $name => $values) {
            $headers[(string) $name] = array_values($values);
        }

        return new HttpResponse($response->getStatusCode(), $headers, (string) $response->getBody());
    }
}
