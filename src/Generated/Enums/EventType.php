<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Generated\Enums;

/**
 * A value this SDK version does not know is read as a plain string, never an error:
 * models type these properties `EventType|string`.
 *
 * Generated from `#/components/schemas/EventType` by bin/generate.php; do not edit.
 */
enum EventType: string
{
    case SellerCreated = 'seller.created';
    case SellerUpdated = 'seller.updated';
    case RegistrationCreated = 'registration.created';
    case RegistrationUpdated = 'registration.updated';
    case RegistrationDeleted = 'registration.deleted';
    case CustomerCreated = 'customer.created';
    case CustomerUpdated = 'customer.updated';
    case CustomerDeleted = 'customer.deleted';
    case ProductCreated = 'product.created';
    case ProductUpdated = 'product.updated';
    case ProductDeleted = 'product.deleted';
    case TransactionCreated = 'transaction.created';
    case ReversalCreated = 'reversal.created';
    case MonitoringApproaching = 'monitoring.approaching';
    case MonitoringExceeded = 'monitoring.exceeded';
    case ImportCompleted = 'import.completed';
    case ReportReady = 'report.ready';
    case RateChanged = 'rate.changed';
    case WebhookEndpointTest = 'webhook_endpoint.test';
}
