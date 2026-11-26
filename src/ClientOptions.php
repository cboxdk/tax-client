<?php

declare(strict_types=1);

namespace Cbox\TaxClient;

use Cbox\TaxClient\Generated\Enums\Environment;
use Cbox\TaxClient\Generated\Spec;
use InvalidArgumentException;

/**
 * How a client talks to the API. Built by the CboxTax constructor from its named
 * arguments; validated once, here.
 */
readonly class ClientOptions
{
    public const string DEFAULT_BASE_URL = 'https://api.cboxtax.com';

    public ?Environment $environment;

    /**
     * @param  string  $apiKey  `sk_test_…`, `sk_live_…`, a publishable `pk_…`, or a Cbox ID access token.
     * @param  Environment|string|null  $environment  `test` or `live`. Only meaningful with a Cbox ID token; an API key's prefix already decides.
     * @param  string  $apiVersion  Sent as `Cboxtax-Version`. Defaults to the version this SDK was generated from.
     */
    public function __construct(
        public string $apiKey,
        Environment|string|null $environment = null,
        public string $baseUrl = self::DEFAULT_BASE_URL,
        public float $timeout = 60.0,
        public int $maxRetries = 2,
        public bool $autoIdempotencyKeys = true,
        public string $apiVersion = Spec::API_VERSION,
    ) {
        if (trim($apiKey) === '') {
            throw new InvalidArgumentException('An API key is required: new CboxTax(apiKey: \'sk_test_…\').');
        }

        if (preg_match('/[\r\n]/', $apiKey) === 1) {
            throw new InvalidArgumentException('The API key contains a line break.');
        }

        if (is_string($environment)) {
            $environment = Environment::tryFrom($environment)
                ?? throw new InvalidArgumentException(sprintf('environment must be "test" or "live", not "%s".', $environment));
        }

        if (preg_match('#^https?://[^/\s]+#i', $baseUrl) !== 1) {
            throw new InvalidArgumentException(sprintf('baseUrl must be an http(s) URL, not "%s".', $baseUrl));
        }

        if ($timeout <= 0) {
            throw new InvalidArgumentException('timeout must be greater than zero seconds.');
        }

        if ($maxRetries < 0) {
            throw new InvalidArgumentException('maxRetries cannot be negative.');
        }

        $this->environment = $environment;
    }
}
