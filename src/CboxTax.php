<?php

declare(strict_types=1);

namespace Cbox\TaxClient;

use Cbox\TaxClient\Generated\Enums\Environment;
use Cbox\TaxClient\Generated\Spec;
use Cbox\TaxClient\Http\CurlTransport;
use Cbox\TaxClient\Http\Requestor;
use Cbox\TaxClient\Http\Sleeper;
use Cbox\TaxClient\Http\SystemSleeper;
use Cbox\TaxClient\Http\Transport;
use Cbox\TaxClient\Resources\AuditEvents;
use Cbox\TaxClient\Resources\Calculations;
use Cbox\TaxClient\Resources\Categories;
use Cbox\TaxClient\Resources\Customers;
use Cbox\TaxClient\Resources\Events;
use Cbox\TaxClient\Resources\Imports;
use Cbox\TaxClient\Resources\Lookups;
use Cbox\TaxClient\Resources\Meta;
use Cbox\TaxClient\Resources\Monitoring;
use Cbox\TaxClient\Resources\Products;
use Cbox\TaxClient\Resources\RegisterLicence;
use Cbox\TaxClient\Resources\RegistrationRules;
use Cbox\TaxClient\Resources\Registrations;
use Cbox\TaxClient\Resources\Reports;
use Cbox\TaxClient\Resources\Sellers;
use Cbox\TaxClient\Resources\TaxIds;
use Cbox\TaxClient\Resources\Transactions;
use Cbox\TaxClient\Resources\WebhookEndpoints;
use Cbox\TaxClient\Resources\Webhooks;

/**
 * The Cbox Tax API client.
 *
 *     $tax = new CboxTax(apiKey: getenv('CBOXTAX_API_KEY'));
 *     $calculation = $tax->calculations->create([...]);
 *
 * One instance is safe to reuse for every call; it holds no per-request state.
 */
class CboxTax
{
    public readonly ClientOptions $options;

    public readonly Calculations $calculations;

    public readonly Transactions $transactions;

    public readonly Sellers $sellers;

    public readonly Registrations $registrations;

    public readonly Customers $customers;

    public readonly Products $products;

    public readonly TaxIds $taxIds;

    public readonly WebhookEndpoints $webhookEndpoints;

    public readonly Events $events;

    public readonly AuditEvents $auditEvents;

    public readonly Imports $imports;

    public readonly Reports $reports;

    public readonly Monitoring $monitoring;

    public readonly Categories $categories;

    public readonly Lookups $lookups;

    public readonly RegistrationRules $registrationRules;

    public readonly RegisterLicence $registerLicence;

    public readonly Meta $meta;

    public readonly Webhooks $webhooks;

    /**
     * @param  string  $apiKey  `sk_test_…`, `sk_live_…`, a publishable `pk_…`, or a Cbox ID access token.
     * @param  Environment|'test'|'live'|null  $environment  Sent as `Cboxtax-Environment`; only meaningful with a Cbox ID token.
     * @param  float  $timeout  Seconds per attempt.
     * @param  int  $maxRetries  Retries after the first attempt, for GETs and idempotent writes.
     * @param  Transport|null  $transport  How requests are sent; ext-curl when null. See Http\Psr18Transport.
     * @param  bool  $autoIdempotencyKeys  Generate an `Idempotency-Key` for every write that has none, so writes are retried safely.
     * @param  Sleeper|null  $sleeper  How the client waits between retries.
     */
    public function __construct(
        string $apiKey,
        Environment|string|null $environment = null,
        string $baseUrl = ClientOptions::DEFAULT_BASE_URL,
        float $timeout = 60.0,
        int $maxRetries = 2,
        ?Transport $transport = null,
        bool $autoIdempotencyKeys = true,
        ?Sleeper $sleeper = null,
        string $apiVersion = Spec::API_VERSION,
    ) {
        $this->options = new ClientOptions($apiKey, $environment, $baseUrl, $timeout, $maxRetries, $autoIdempotencyKeys, $apiVersion);

        $requestor = new Requestor($this->options, $transport ?? new CurlTransport, $sleeper ?? new SystemSleeper);

        $this->calculations = new Calculations($requestor);
        $this->transactions = new Transactions($requestor);
        $this->sellers = new Sellers($requestor);
        $this->registrations = new Registrations($requestor);
        $this->customers = new Customers($requestor);
        $this->products = new Products($requestor);
        $this->taxIds = new TaxIds($requestor);
        $this->webhookEndpoints = new WebhookEndpoints($requestor);
        $this->events = new Events($requestor);
        $this->auditEvents = new AuditEvents($requestor);
        $this->imports = new Imports($requestor);
        $this->reports = new Reports($requestor);
        $this->monitoring = new Monitoring($requestor);
        $this->categories = new Categories($requestor);
        $this->lookups = new Lookups($requestor);
        $this->registrationRules = new RegistrationRules($requestor);
        $this->registerLicence = new RegisterLicence($requestor);
        $this->meta = new Meta($requestor);
        $this->webhooks = new Webhooks;
    }
}
