<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\AuditEvent;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * The audit log: who changed what, from where.
 *
 * @phpstan-import-type ListAuditEventsQuery from RequestShapes
 */
class AuditEvents extends ApiResource
{
    /**
     * @param  ListAuditEventsQuery  $params
     * @return Page<AuditEvent>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListAuditEvents, [], $params, AuditEvent::fromReader(...), $options);
    }

    /**
     * @param  ListAuditEventsQuery  $params
     * @return Generator<int, AuditEvent, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListAuditEvents, [], $params, AuditEvent::fromReader(...), static fn (AuditEvent $event): string => $event->id, $options);
    }
}
