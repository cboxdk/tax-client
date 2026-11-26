<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Event;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Events: what happened, as delivered to webhook endpoints. List them to catch up
 * on deliveries you missed.
 *
 * @phpstan-import-type ListEventsQuery from RequestShapes
 */
class Events extends ApiResource
{
    public function retrieve(string $id, ?RequestOptions $options = null): Event
    {
        $response = $this->call(Operation::GetEvent, ['event' => $id], options: $options);

        return Event::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListEventsQuery  $params
     * @return Page<Event>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListEvents, [], $params, Event::fromReader(...), $options);
    }

    /**
     * @param  ListEventsQuery  $params
     * @return Generator<int, Event, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListEvents, [], $params, Event::fromReader(...), static fn (Event $event): string => $event->id, $options);
    }
}
