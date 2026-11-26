<?php

declare(strict_types=1);

use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\Exceptions\ConnectionException;
use Cbox\TaxClient\Http\CurlTransport;
use Cbox\TaxClient\Http\HttpRequest;
use Cbox\TaxClient\Http\Psr18Transport;
use Cbox\TaxClient\Testing\FakeSleeper;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * A PSR-18 client that records the request and answers with a canned response.
 */
final class RecordingPsrClient implements ClientInterface
{
    public ?RequestInterface $request = null;

    public function __construct(private ?ResponseInterface $response = null) {}

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->request = $request;

        return $this->response ?? throw new class('down', $request) extends RuntimeException implements NetworkExceptionInterface
        {
            public function __construct(string $message, private RequestInterface $request)
            {
                parent::__construct($message);
            }

            public function getRequest(): RequestInterface
            {
                return $this->request;
            }
        };
    }
}

it('sends through a PSR-18 client', function (): void {
    $psr = new RecordingPsrClient(new Response(201, ['Request-Id' => 'req_psr', 'Content-Type' => 'application/json'], (string) json_encode(sellerBody())));
    $factory = new Psr17Factory;
    $client = new CboxTax(apiKey: 'sk_test_psr', baseUrl: 'https://api.test', transport: new Psr18Transport($psr, $factory, $factory));

    $seller = $client->sellers->create(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);

    expect($seller->meta?->requestId)->toBe('req_psr')
        ->and($psr->request?->getMethod())->toBe('POST')
        ->and((string) $psr->request?->getUri())->toBe('https://api.test/v1/sellers')
        ->and($psr->request?->getHeaderLine('Authorization'))->toBe('Bearer sk_test_psr')
        ->and($psr->request?->getHeaderLine('Idempotency-Key'))->not->toBe('')
        ->and(json_decode((string) $psr->request?->getBody(), true))->toBe(['name' => 'A', 'country' => 'DK', 'default_currency' => 'DKK']);
});

it('turns a PSR-18 network failure into a ConnectionException', function (): void {
    $factory = new Psr17Factory;
    $transport = new Psr18Transport(new RecordingPsrClient, $factory, $factory);

    $transport->send(new HttpRequest('GET', 'https://api.test/v1/health'));
})->throws(ConnectionException::class, 'down');

it('throws a ConnectionException when nothing listens', function (): void {
    $client = new CboxTax(apiKey: 'sk_test_x', baseUrl: 'http://127.0.0.1:1', timeout: 2.0, maxRetries: 1, transport: new CurlTransport, sleeper: $sleeper = new FakeSleeper);

    expect(fn () => $client->sellers->retrieve('sel_1'))->toThrow(ConnectionException::class)
        ->and($sleeper->sleeps)->toHaveCount(1);
});
