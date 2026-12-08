<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated;

use Cbox\TaxClient\Generated\Enums\CustomerType;
use Cbox\TaxClient\Generated\Enums\EuThreshold;
use Cbox\TaxClient\Generated\Enums\EventType;
use Cbox\TaxClient\Generated\Enums\ExemptionType;
use Cbox\TaxClient\Generated\Enums\MarginGoods;
use Cbox\TaxClient\Generated\Enums\MarginMethod;
use Cbox\TaxClient\Generated\Enums\MonitoringStatus;
use Cbox\TaxClient\Generated\Enums\PresenceKind;
use Cbox\TaxClient\Generated\Enums\Pricing;
use Cbox\TaxClient\Generated\Enums\PurchaserType;
use Cbox\TaxClient\Generated\Enums\RegistrationScheme;
use Cbox\TaxClient\Generated\Enums\RegistrationStatus;
use Cbox\TaxClient\Generated\Enums\ReportFormat;
use Cbox\TaxClient\Generated\Enums\ReportType;
use Cbox\TaxClient\Generated\Enums\Rounding;
use Cbox\TaxClient\Generated\Enums\TaxBehavior;

/**
 * PHPStan array shapes for every request body and query string, so a typo in a
 * field name or a float where an amount string belongs fails static analysis
 * instead of the API call. Import one with
 * `@phpstan-import-type SellerCreate from RequestShapes`.
 *
 * Generated from the spec by bin/generate.php; do not edit.
 *
 * Amounts are strings (`"100.00"`), never floats. Keys not listed here are sent
 * as-is, so a field the API adds later works before this SDK knows it.
 *
 * @phpstan-type CalculationCreate array{
 *     seller: string,
 *     customer: string|InlineCustomer,
 *     currency: string,
 *     pricing?: Pricing|'exclusive'|'inclusive',
 *     date?: string,
 *     rounding?: Rounding|'line'|'invoice',
 *     marketplace?: bool,
 *     ship_from?: ShipFrom,
 *     facts?: array<string, bool|int|float|string>,
 *     strict?: bool,
 *     lines: CalculationLines,
 * }
 * @phpstan-type CalculationLines list<array{
 *     id: string,
 *     amount: string,
 *     quantity?: int,
 *     category?: string|null,
 *     commodity_code?: string|null,
 *     product?: string|null,
 *     delivery?: 'transport'|'handling'|null,
 *     facts?: array<string, bool|int|float|string>,
 *     margin_scheme?: MarginSchemeElection|null,
 * }>
 * @phpstan-type CreateRegisterLicenceReportBody array{
 *     sellers: int,
 *     seller_list?: list<RegisterLicenceSeller>|null,
 *     note?: string|null,
 *     period?: string|null,
 * }
 * @phpstan-type CreateReportBody array{
 *     type: ReportType|'tax_by_jurisdiction'|'oss_summary'|'us_summary',
 *     format?: ReportFormat|'csv'|'xlsx',
 *     from: string,
 *     to: string,
 *     seller?: string|null,
 * }
 * @phpstan-type CustomerAddress array{
 *     country: string,
 *     subdivision?: string|null,
 *     postal_code?: string|null,
 *     city?: string|null,
 *     line1?: string|null,
 *     line2?: string|null,
 * }
 * @phpstan-type CustomerCreate array{
 *     type: CustomerType|'business'|'consumer',
 *     name?: string|null,
 *     email?: string|null,
 *     address: CustomerAddress,
 *     tax_id?: string|null,
 *     purchaser?: PurchaserType|'federal_government'|'state_or_local_government'|'tribal_government'|'foreign_diplomat'|'charitable_organization'|'religious_organization'|'resale'|'agricultural_production'|'industrial_production'|'direct_pay_permit'|'direct_mail'|'educational_organization'|'other'|'diplomatic_or_consular'|'international_body'|'armed_forces'|'public_body'|null,
 *     exemptions?: list<Exemption>,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type CustomerUpdate array{
 *     type?: CustomerType|'business'|'consumer',
 *     name?: string|null,
 *     email?: string|null,
 *     address?: CustomerAddress,
 *     tax_id?: string|null,
 *     purchaser?: PurchaserType|'federal_government'|'state_or_local_government'|'tribal_government'|'foreign_diplomat'|'charitable_organization'|'religious_organization'|'resale'|'agricultural_production'|'industrial_production'|'direct_pay_permit'|'direct_mail'|'educational_organization'|'other'|'diplomatic_or_consular'|'international_body'|'armed_forces'|'public_body'|null,
 *     exemptions?: list<Exemption>,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type Exemption array{
 *     type: ExemptionType|'resale'|'nonprofit'|'government'|'other',
 *     reference: string,
 *     countries?: list<string>,
 *     subdivisions?: list<string>,
 *     valid_from?: string|null,
 *     valid_until?: string|null,
 * }
 * @phpstan-type FinalizeCreate array{
 *     reference: string,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type GetMonitoringQuery array{
 *     seller: string,
 * }
 * @phpstan-type GetRegistrationFormQuery array{
 *     country: 'GB'|'US',
 *     subdivision?: string,
 * }
 * @phpstan-type GetRegistrationRulesQuery array{
 *     country: 'GB'|'US',
 *     subdivision?: string,
 *     as_of?: string,
 * }
 * @phpstan-type GetSellerRegistrationFormQuery array{
 *     country: 'GB'|'US',
 *     subdivision?: string,
 * }
 * @phpstan-type InlineCustomer array{
 *     type: CustomerType|'business'|'consumer',
 *     address: array{
 *         country: string,
 *         subdivision?: string|null,
 *         postal_code?: string|null,
 *         city?: string|null,
 *         line1?: string|null,
 *     },
 *     tax_id?: string|null,
 *     purchaser?: PurchaserType|'federal_government'|'state_or_local_government'|'tribal_government'|'foreign_diplomat'|'charitable_organization'|'religious_organization'|'resale'|'agricultural_production'|'industrial_production'|'direct_pay_permit'|'direct_mail'|'educational_organization'|'other'|'diplomatic_or_consular'|'international_body'|'armed_forces'|'public_body'|null,
 * }
 * @phpstan-type ListAuditEventsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 *     object_id?: string,
 * }
 * @phpstan-type ListCoverageQuery array{
 *     state?: string,
 * }
 * @phpstan-type ListCustomersQuery array{
 *     limit?: int,
 *     starting_after?: string,
 *     tax_id?: string,
 * }
 * @phpstan-type ListEventsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 *     type?: EventType|'seller.created'|'seller.updated'|'registration.created'|'registration.updated'|'registration.deleted'|'customer.created'|'customer.updated'|'customer.deleted'|'product.created'|'product.updated'|'product.deleted'|'transaction.created'|'reversal.created'|'monitoring.approaching'|'monitoring.exceeded'|'import.completed'|'report.ready'|'rate.changed'|'webhook_endpoint.test',
 * }
 * @phpstan-type ListFactsQuery array{
 *     prefix?: string,
 * }
 * @phpstan-type ListMonitoringQuery array{
 *     seller?: string,
 *     status?: MonitoringStatus|'below'|'approaching'|'exceeded'|'registered'|'unknown'|'not_applicable',
 * }
 * @phpstan-type ListProductsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 *     sku?: string,
 * }
 * @phpstan-type ListRegisterLicenceReportsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 * }
 * @phpstan-type ListRegistrationsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 * }
 * @phpstan-type ListReversalsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 * }
 * @phpstan-type ListSellerObligationsQuery array{
 *     jurisdiction?: string,
 * }
 * @phpstan-type ListSellersQuery array{
 *     limit?: int,
 *     starting_after?: string,
 * }
 * @phpstan-type ListTransactionsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 *     seller?: string,
 *     reference?: string,
 *     tax_date_from?: string,
 *     tax_date_to?: string,
 * }
 * @phpstan-type ListWebhookEndpointsQuery array{
 *     limit?: int,
 *     starting_after?: string,
 * }
 * @phpstan-type LookupCompanyQuery array{
 *     tax_id: string,
 *     country?: string,
 * }
 * @phpstan-type MarginSchemeElection array{
 *     purchase_price?: string,
 *     goods?: MarginGoods|'second_hand_goods'|'works_of_art'|'collectors_items'|'antiques',
 *     method?: MarginMethod|'individual'|'global',
 * }
 * @phpstan-type Presence array{
 *     country: string,
 *     subdivision?: string|null,
 *     kind?: PresenceKind|'office'|'staff'|'inventory'|'inventory_held_by_others'|'other'|null,
 *     since?: string|null,
 *     until?: string|null,
 * }
 * @phpstan-type ProductCreate array{
 *     sku: string,
 *     name: string,
 *     category?: string|null,
 *     commodity_code?: string|null,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type ProductUpdate array{
 *     sku?: string,
 *     name?: string,
 *     category?: string|null,
 *     commodity_code?: string|null,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type RegisterLicenceSeller array{
 *     name: string,
 *     country?: string|null,
 *     tax_id?: string|null,
 * }
 * @phpstan-type RegistrationCreate array{
 *     country: string,
 *     subdivision?: string|null,
 *     scheme: RegistrationScheme|'domestic'|'oss'|'ioss'|'us_permit'|'remote_election'|'small_business',
 *     number?: string|null,
 *     valid_from?: string|null,
 *     valid_until?: string|null,
 *     status?: RegistrationStatus|'registered'|'applied'|'not_required',
 *     details?: array{
 *         applied_on?: string|null,
 *         reason?: string|null,
 *     },
 * }
 * @phpstan-type RegistrationUpdate array{
 *     country?: string,
 *     subdivision?: string|null,
 *     scheme?: RegistrationScheme|'domestic'|'oss'|'ioss'|'us_permit'|'remote_election'|'small_business',
 *     number?: string|null,
 *     valid_from?: string|null,
 *     valid_until?: string|null,
 *     status?: RegistrationStatus|'registered'|'applied'|'not_required',
 *     details?: array{
 *         applied_on?: string|null,
 *         reason?: string|null,
 *     },
 * }
 * @phpstan-type ReversalCreate array{
 *     reference?: string|null,
 *     reason?: string|null,
 *     lines?: list<array{
 *         id: string,
 *         amount?: string|null,
 *     }>,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type SellerCreate array{
 *     name: string,
 *     country: string,
 *     tax_id?: string|null,
 *     default_currency: string,
 *     tax_behavior?: TaxBehavior|'exclusive'|'inclusive'|'automatic',
 *     eu_threshold?: EuThreshold|'unknown'|'below'|'exceeded',
 *     eu_threshold_since?: string,
 *     ship_from?: list<ShipFrom>,
 *     presence?: list<Presence>,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type SellerUpdate array{
 *     name?: string,
 *     country?: string,
 *     tax_id?: string|null,
 *     default_currency?: string,
 *     tax_behavior?: TaxBehavior|'exclusive'|'inclusive'|'automatic',
 *     eu_threshold?: EuThreshold|'unknown'|'below'|'exceeded',
 *     eu_threshold_since?: string,
 *     ship_from?: list<ShipFrom>,
 *     presence?: list<Presence>,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type ShipFrom array{
 *     country: string,
 *     subdivision?: string|null,
 *     postal_code?: string|null,
 *     city?: string|null,
 *     line1?: string|null,
 * }
 * @phpstan-type TransactionCreate array{
 *     seller: string,
 *     customer: string|InlineCustomer,
 *     currency: string,
 *     pricing?: Pricing|'exclusive'|'inclusive',
 *     date?: string,
 *     rounding?: Rounding|'line'|'invoice',
 *     marketplace?: bool,
 *     ship_from?: ShipFrom,
 *     facts?: array<string, bool|int|float|string>,
 *     strict?: bool,
 *     lines: CalculationLines,
 *     reference: string,
 *     metadata?: array<string, string>,
 * }
 * @phpstan-type ValidateTaxIdBody array{
 *     tax_id: string,
 *     country?: string,
 * }
 * @phpstan-type WebhookEndpointCreate array{
 *     url: string,
 *     description?: string|null,
 *     events: list<string>,
 *     enabled?: bool,
 * }
 * @phpstan-type WebhookEndpointUpdate array{
 *     url?: string,
 *     description?: string|null,
 *     events?: list<string>,
 *     enabled?: bool,
 * }
 */
final class RequestShapes
{
    private function __construct() {}
}
