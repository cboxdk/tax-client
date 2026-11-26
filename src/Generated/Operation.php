<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated;

/**
 * Every operation in the Cbox Tax API: its method, path template, and parameters.
 * The client builds every request from this table, and a test proves every
 * operation is reachable through a resource method.
 *
 * Generated from the spec's `paths` by bin/generate.php; do not edit.
 */
enum Operation: string
{
    /**
     * Whether this server can calculate.
     *
     * `GET /v1/health`
     */
    case GetHealth = 'getHealth';

    /**
     * This document.
     *
     * `GET /v1/openapi.json`
     */
    case GetOpenApi = 'getOpenApi';

    /**
     * List sellers.
     *
     * `GET /v1/sellers`
     */
    case ListSellers = 'listSellers';

    /**
     * Create a seller.
     *
     * `POST /v1/sellers`
     */
    case CreateSeller = 'createSeller';

    /**
     * Retrieve a seller.
     *
     * `GET /v1/sellers/{seller}`
     */
    case GetSeller = 'getSeller';

    /**
     * Update a seller.
     *
     * `PATCH /v1/sellers/{seller}`
     */
    case UpdateSeller = 'updateSeller';

    /**
     * List a seller's registrations.
     *
     * `GET /v1/sellers/{seller}/registrations`
     */
    case ListRegistrations = 'listRegistrations';

    /**
     * Register a seller somewhere.
     *
     * `POST /v1/sellers/{seller}/registrations`
     */
    case CreateRegistration = 'createRegistration';

    /**
     * Update a registration.
     *
     * `PATCH /v1/registrations/{registration}`
     */
    case UpdateRegistration = 'updateRegistration';

    /**
     * Remove a registration.
     *
     * `DELETE /v1/registrations/{registration}`
     */
    case DeleteRegistration = 'deleteRegistration';

    /**
     * Calculate a basket.
     *
     * `POST /v1/calculations`
     */
    case CreateCalculation = 'createCalculation';

    /**
     * Retrieve a calculation.
     *
     * `GET /v1/calculations/{calculation}`
     */
    case GetCalculation = 'getCalculation';

    /**
     * Finalize a calculation.
     *
     * `POST /v1/calculations/{calculation}/finalize`
     */
    case FinalizeCalculation = 'finalizeCalculation';

    /**
     * List transactions.
     *
     * `GET /v1/transactions`
     */
    case ListTransactions = 'listTransactions';

    /**
     * Calculate and finalize in one call.
     *
     * `POST /v1/transactions`
     */
    case CreateTransaction = 'createTransaction';

    /**
     * Retrieve a transaction by its invoice reference.
     *
     * `GET /v1/transactions/by-reference/{reference}`
     */
    case GetTransactionByReference = 'getTransactionByReference';

    /**
     * Retrieve a transaction.
     *
     * `GET /v1/transactions/{transaction}`
     */
    case GetTransaction = 'getTransaction';

    /**
     * List a transaction's reversals.
     *
     * `GET /v1/transactions/{transaction}/reversals`
     */
    case ListReversals = 'listReversals';

    /**
     * Reverse a transaction, fully or per line.
     *
     * `POST /v1/transactions/{transaction}/reversals`
     */
    case CreateReversal = 'createReversal';

    /**
     * List customers.
     *
     * `GET /v1/customers`
     */
    case ListCustomers = 'listCustomers';

    /**
     * Save a customer.
     *
     * `POST /v1/customers`
     */
    case CreateCustomer = 'createCustomer';

    /**
     * Retrieve a customer.
     *
     * `GET /v1/customers/{customer}`
     */
    case GetCustomer = 'getCustomer';

    /**
     * Update a customer.
     *
     * `PATCH /v1/customers/{customer}`
     */
    case UpdateCustomer = 'updateCustomer';

    /**
     * Delete a customer.
     *
     * `DELETE /v1/customers/{customer}`
     */
    case DeleteCustomer = 'deleteCustomer';

    /**
     * List products.
     *
     * `GET /v1/products`
     */
    case ListProducts = 'listProducts';

    /**
     * Save a product.
     *
     * `POST /v1/products`
     */
    case CreateProduct = 'createProduct';

    /**
     * Retrieve a product.
     *
     * `GET /v1/products/{product}`
     */
    case GetProduct = 'getProduct';

    /**
     * Update a product.
     *
     * `PATCH /v1/products/{product}`
     */
    case UpdateProduct = 'updateProduct';

    /**
     * Delete a product.
     *
     * `DELETE /v1/products/{product}`
     */
    case DeleteProduct = 'deleteProduct';

    /**
     * Check a VAT or GST number.
     *
     * `POST /v1/tax-ids/validate`
     */
    case ValidateTaxId = 'validateTaxId';

    /**
     * Look up a company by its VAT number.
     *
     * `GET /v1/companies/lookup`
     */
    case LookupCompany = 'lookupCompany';

    /**
     * List webhook endpoints.
     *
     * `GET /v1/webhook-endpoints`
     */
    case ListWebhookEndpoints = 'listWebhookEndpoints';

    /**
     * Create a webhook endpoint.
     *
     * `POST /v1/webhook-endpoints`
     */
    case CreateWebhookEndpoint = 'createWebhookEndpoint';

    /**
     * Retrieve a webhook endpoint.
     *
     * `GET /v1/webhook-endpoints/{endpoint}`
     */
    case GetWebhookEndpoint = 'getWebhookEndpoint';

    /**
     * Update a webhook endpoint.
     *
     * `PATCH /v1/webhook-endpoints/{endpoint}`
     */
    case UpdateWebhookEndpoint = 'updateWebhookEndpoint';

    /**
     * Delete a webhook endpoint.
     *
     * `DELETE /v1/webhook-endpoints/{endpoint}`
     */
    case DeleteWebhookEndpoint = 'deleteWebhookEndpoint';

    /**
     * List events.
     *
     * `GET /v1/events`
     */
    case ListEvents = 'listEvents';

    /**
     * Retrieve an event.
     *
     * `GET /v1/events/{event}`
     */
    case GetEvent = 'getEvent';

    /**
     * List audit events.
     *
     * `GET /v1/audit-events`
     */
    case ListAuditEvents = 'listAuditEvents';

    /**
     * Import historical sales from a CSV.
     *
     * `POST /v1/imports`
     */
    case CreateImport = 'createImport';

    /**
     * Retrieve an import.
     *
     * `GET /v1/imports/{import}`
     */
    case GetImport = 'getImport';

    /**
     * Request a report.
     *
     * `POST /v1/reports`
     */
    case CreateReport = 'createReport';

    /**
     * Retrieve a report.
     *
     * `GET /v1/reports/{report}`
     */
    case GetReport = 'getReport';

    /**
     * Where the licence reports stand.
     *
     * `GET /v1/register/licence`
     */
    case GetRegisterLicence = 'getRegisterLicence';

    /**
     * List licence reports.
     *
     * `GET /v1/register/licence/reports`
     */
    case ListRegisterLicenceReports = 'listRegisterLicenceReports';

    /**
     * Send a licence report.
     *
     * `POST /v1/register/licence/reports`
     */
    case CreateRegisterLicenceReport = 'createRegisterLicenceReport';

    /**
     * Where each seller stands against registration thresholds.
     *
     * `GET /v1/monitoring`
     */
    case ListMonitoring = 'listMonitoring';

    /**
     * One jurisdiction, with the transactions that count.
     *
     * `GET /v1/monitoring/{jurisdiction}`
     */
    case GetMonitoring = 'getMonitoring';

    /**
     * What a seller must register for, and by when.
     *
     * `GET /v1/sellers/{seller}/obligations`
     */
    case ListSellerObligations = 'listSellerObligations';

    /**
     * List tax categories.
     *
     * `GET /v1/categories`
     */
    case ListCategories = 'listCategories';

    /**
     * List the facts a rule can read.
     *
     * `GET /v1/facts`
     */
    case ListFacts = 'listFacts';

    /**
     * What a calculation can answer today.
     *
     * `GET /v1/coverage`
     */
    case ListCoverage = 'listCoverage';

    /**
     * How a duty to register arises in a jurisdiction.
     *
     * `GET /v1/registration-rules`
     */
    case GetRegistrationRules = 'getRegistrationRules';

    /**
     * The form for a registration scheme in a jurisdiction.
     *
     * `GET /v1/registration-forms/{scheme}`
     */
    case GetRegistrationForm = 'getRegistrationForm';

    /**
     * A seller's registration form, filled in.
     *
     * `GET /v1/sellers/{seller}/registration-forms/{scheme}`
     */
    case GetSellerRegistrationForm = 'getSellerRegistrationForm';

    /**
     * The HTTP method.
     */
    public function method(): string
    {
        return match ($this) {
            self::GetHealth, self::GetOpenApi, self::ListSellers, self::GetSeller, self::ListRegistrations, self::GetCalculation, self::ListTransactions, self::GetTransactionByReference, self::GetTransaction, self::ListReversals, self::ListCustomers, self::GetCustomer, self::ListProducts, self::GetProduct, self::LookupCompany, self::ListWebhookEndpoints, self::GetWebhookEndpoint, self::ListEvents, self::GetEvent, self::ListAuditEvents, self::GetImport, self::GetReport, self::GetRegisterLicence, self::ListRegisterLicenceReports, self::ListMonitoring, self::GetMonitoring, self::ListSellerObligations, self::ListCategories, self::ListFacts, self::ListCoverage, self::GetRegistrationRules, self::GetRegistrationForm, self::GetSellerRegistrationForm => 'GET',
            self::CreateSeller, self::CreateRegistration, self::CreateCalculation, self::FinalizeCalculation, self::CreateTransaction, self::CreateReversal, self::CreateCustomer, self::CreateProduct, self::ValidateTaxId, self::CreateWebhookEndpoint, self::CreateImport, self::CreateReport, self::CreateRegisterLicenceReport => 'POST',
            self::UpdateSeller, self::UpdateRegistration, self::UpdateCustomer, self::UpdateProduct, self::UpdateWebhookEndpoint => 'PATCH',
            self::DeleteRegistration, self::DeleteCustomer, self::DeleteProduct, self::DeleteWebhookEndpoint => 'DELETE',
        };
    }

    /**
     * The path template, with `{name}` placeholders.
     */
    public function path(): string
    {
        return match ($this) {
            self::GetHealth => '/v1/health',
            self::GetOpenApi => '/v1/openapi.json',
            self::ListSellers, self::CreateSeller => '/v1/sellers',
            self::GetSeller, self::UpdateSeller => '/v1/sellers/{seller}',
            self::ListRegistrations, self::CreateRegistration => '/v1/sellers/{seller}/registrations',
            self::UpdateRegistration, self::DeleteRegistration => '/v1/registrations/{registration}',
            self::CreateCalculation => '/v1/calculations',
            self::GetCalculation => '/v1/calculations/{calculation}',
            self::FinalizeCalculation => '/v1/calculations/{calculation}/finalize',
            self::ListTransactions, self::CreateTransaction => '/v1/transactions',
            self::GetTransactionByReference => '/v1/transactions/by-reference/{reference}',
            self::GetTransaction => '/v1/transactions/{transaction}',
            self::ListReversals, self::CreateReversal => '/v1/transactions/{transaction}/reversals',
            self::ListCustomers, self::CreateCustomer => '/v1/customers',
            self::GetCustomer, self::UpdateCustomer, self::DeleteCustomer => '/v1/customers/{customer}',
            self::ListProducts, self::CreateProduct => '/v1/products',
            self::GetProduct, self::UpdateProduct, self::DeleteProduct => '/v1/products/{product}',
            self::ValidateTaxId => '/v1/tax-ids/validate',
            self::LookupCompany => '/v1/companies/lookup',
            self::ListWebhookEndpoints, self::CreateWebhookEndpoint => '/v1/webhook-endpoints',
            self::GetWebhookEndpoint, self::UpdateWebhookEndpoint, self::DeleteWebhookEndpoint => '/v1/webhook-endpoints/{endpoint}',
            self::ListEvents => '/v1/events',
            self::GetEvent => '/v1/events/{event}',
            self::ListAuditEvents => '/v1/audit-events',
            self::CreateImport => '/v1/imports',
            self::GetImport => '/v1/imports/{import}',
            self::CreateReport => '/v1/reports',
            self::GetReport => '/v1/reports/{report}',
            self::GetRegisterLicence => '/v1/register/licence',
            self::ListRegisterLicenceReports, self::CreateRegisterLicenceReport => '/v1/register/licence/reports',
            self::ListMonitoring => '/v1/monitoring',
            self::GetMonitoring => '/v1/monitoring/{jurisdiction}',
            self::ListSellerObligations => '/v1/sellers/{seller}/obligations',
            self::ListCategories => '/v1/categories',
            self::ListFacts => '/v1/facts',
            self::ListCoverage => '/v1/coverage',
            self::GetRegistrationRules => '/v1/registration-rules',
            self::GetRegistrationForm => '/v1/registration-forms/{scheme}',
            self::GetSellerRegistrationForm => '/v1/sellers/{seller}/registration-forms/{scheme}',
        };
    }

    /**
     * The path placeholders, in order.
     *
     * @return list<string>
     */
    public function pathParams(): array
    {
        return match ($this) {
            self::GetHealth, self::GetOpenApi, self::ListSellers, self::CreateSeller, self::CreateCalculation, self::ListTransactions, self::CreateTransaction, self::ListCustomers, self::CreateCustomer, self::ListProducts, self::CreateProduct, self::ValidateTaxId, self::LookupCompany, self::ListWebhookEndpoints, self::CreateWebhookEndpoint, self::ListEvents, self::ListAuditEvents, self::CreateImport, self::CreateReport, self::GetRegisterLicence, self::ListRegisterLicenceReports, self::CreateRegisterLicenceReport, self::ListMonitoring, self::ListCategories, self::ListFacts, self::ListCoverage, self::GetRegistrationRules => [],
            self::GetSeller, self::UpdateSeller, self::ListRegistrations, self::CreateRegistration, self::ListSellerObligations => ['seller'],
            self::UpdateRegistration, self::DeleteRegistration => ['registration'],
            self::GetCalculation, self::FinalizeCalculation => ['calculation'],
            self::GetTransactionByReference => ['reference'],
            self::GetTransaction, self::ListReversals, self::CreateReversal => ['transaction'],
            self::GetCustomer, self::UpdateCustomer, self::DeleteCustomer => ['customer'],
            self::GetProduct, self::UpdateProduct, self::DeleteProduct => ['product'],
            self::GetWebhookEndpoint, self::UpdateWebhookEndpoint, self::DeleteWebhookEndpoint => ['endpoint'],
            self::GetEvent => ['event'],
            self::GetImport => ['import'],
            self::GetReport => ['report'],
            self::GetMonitoring => ['jurisdiction'],
            self::GetRegistrationForm => ['scheme'],
            self::GetSellerRegistrationForm => ['seller', 'scheme'],
        };
    }

    /**
     * The query parameters the spec declares.
     *
     * @return list<string>
     */
    public function queryParams(): array
    {
        return match ($this) {
            self::GetHealth, self::GetOpenApi, self::CreateSeller, self::GetSeller, self::UpdateSeller, self::CreateRegistration, self::UpdateRegistration, self::DeleteRegistration, self::CreateCalculation, self::GetCalculation, self::FinalizeCalculation, self::CreateTransaction, self::GetTransactionByReference, self::GetTransaction, self::CreateReversal, self::CreateCustomer, self::GetCustomer, self::UpdateCustomer, self::DeleteCustomer, self::CreateProduct, self::GetProduct, self::UpdateProduct, self::DeleteProduct, self::ValidateTaxId, self::CreateWebhookEndpoint, self::GetWebhookEndpoint, self::UpdateWebhookEndpoint, self::DeleteWebhookEndpoint, self::GetEvent, self::CreateImport, self::GetImport, self::CreateReport, self::GetReport, self::GetRegisterLicence, self::CreateRegisterLicenceReport, self::ListCategories => [],
            self::ListSellers, self::ListRegistrations, self::ListReversals, self::ListWebhookEndpoints, self::ListRegisterLicenceReports => ['limit', 'starting_after'],
            self::ListTransactions => ['limit', 'starting_after', 'seller', 'reference', 'tax_date_from', 'tax_date_to'],
            self::ListCustomers => ['limit', 'starting_after', 'tax_id'],
            self::ListProducts => ['limit', 'starting_after', 'sku'],
            self::LookupCompany => ['tax_id', 'country'],
            self::ListEvents => ['limit', 'starting_after', 'type'],
            self::ListAuditEvents => ['limit', 'starting_after', 'object_id'],
            self::ListMonitoring => ['seller', 'status'],
            self::GetMonitoring => ['seller'],
            self::ListSellerObligations => ['jurisdiction'],
            self::ListFacts => ['prefix'],
            self::ListCoverage => ['state'],
            self::GetRegistrationRules => ['country', 'subdivision', 'as_of'],
            self::GetRegistrationForm, self::GetSellerRegistrationForm => ['country', 'subdivision'],
        };
    }

    /**
     * The request body's media type, or null when it has none.
     */
    public function requestContentType(): ?string
    {
        return match ($this) {
            self::GetHealth, self::GetOpenApi, self::ListSellers, self::GetSeller, self::ListRegistrations, self::DeleteRegistration, self::GetCalculation, self::ListTransactions, self::GetTransactionByReference, self::GetTransaction, self::ListReversals, self::ListCustomers, self::GetCustomer, self::DeleteCustomer, self::ListProducts, self::GetProduct, self::DeleteProduct, self::LookupCompany, self::ListWebhookEndpoints, self::GetWebhookEndpoint, self::DeleteWebhookEndpoint, self::ListEvents, self::GetEvent, self::ListAuditEvents, self::GetImport, self::GetReport, self::GetRegisterLicence, self::ListRegisterLicenceReports, self::ListMonitoring, self::GetMonitoring, self::ListSellerObligations, self::ListCategories, self::ListFacts, self::ListCoverage, self::GetRegistrationRules, self::GetRegistrationForm, self::GetSellerRegistrationForm => null,
            self::CreateSeller, self::UpdateSeller, self::CreateRegistration, self::UpdateRegistration, self::CreateCalculation, self::FinalizeCalculation, self::CreateTransaction, self::CreateReversal, self::CreateCustomer, self::UpdateCustomer, self::CreateProduct, self::UpdateProduct, self::ValidateTaxId, self::CreateWebhookEndpoint, self::UpdateWebhookEndpoint, self::CreateReport, self::CreateRegisterLicenceReport => 'application/json',
            self::CreateImport => 'multipart/form-data',
        };
    }

    /**
     * Whether the operation takes an `Idempotency-Key` header.
     */
    public function acceptsIdempotencyKey(): bool
    {
        return match ($this) {
            self::GetHealth, self::GetOpenApi, self::ListSellers, self::GetSeller, self::ListRegistrations, self::GetCalculation, self::ListTransactions, self::GetTransactionByReference, self::GetTransaction, self::ListReversals, self::ListCustomers, self::GetCustomer, self::ListProducts, self::GetProduct, self::LookupCompany, self::ListWebhookEndpoints, self::GetWebhookEndpoint, self::ListEvents, self::GetEvent, self::ListAuditEvents, self::GetImport, self::GetReport, self::GetRegisterLicence, self::ListRegisterLicenceReports, self::ListMonitoring, self::GetMonitoring, self::ListSellerObligations, self::ListCategories, self::ListFacts, self::ListCoverage, self::GetRegistrationRules, self::GetRegistrationForm, self::GetSellerRegistrationForm => false,
            self::CreateSeller, self::UpdateSeller, self::CreateRegistration, self::UpdateRegistration, self::DeleteRegistration, self::CreateCalculation, self::FinalizeCalculation, self::CreateTransaction, self::CreateReversal, self::CreateCustomer, self::UpdateCustomer, self::DeleteCustomer, self::CreateProduct, self::UpdateProduct, self::DeleteProduct, self::ValidateTaxId, self::CreateWebhookEndpoint, self::UpdateWebhookEndpoint, self::DeleteWebhookEndpoint, self::CreateImport, self::CreateReport, self::CreateRegisterLicenceReport => true,
        };
    }
}
