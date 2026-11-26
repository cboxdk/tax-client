<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Deleted;
use Cbox\TaxClient\Generated\Models\WebhookEndpoint;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Webhook endpoints: where events are delivered. The signing secret is in the
 * response that created the endpoint, and only there.
 *
 * @phpstan-import-type WebhookEndpointCreate from RequestShapes
 * @phpstan-import-type WebhookEndpointUpdate from RequestShapes
 * @phpstan-import-type ListWebhookEndpointsQuery from RequestShapes
 */
class WebhookEndpoints extends ApiResource
{
    /**
     * @param  WebhookEndpointCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): WebhookEndpoint
    {
        $response = $this->call(Operation::CreateWebhookEndpoint, json: $params, options: $options);

        return WebhookEndpoint::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): WebhookEndpoint
    {
        $response = $this->call(Operation::GetWebhookEndpoint, ['endpoint' => $id], options: $options);

        return WebhookEndpoint::fromArray($response->body, $response->meta);
    }

    /**
     * @param  WebhookEndpointUpdate  $params
     */
    public function update(string $id, array $params, ?RequestOptions $options = null): WebhookEndpoint
    {
        $response = $this->call(Operation::UpdateWebhookEndpoint, ['endpoint' => $id], json: $params, options: $options);

        return WebhookEndpoint::fromArray($response->body, $response->meta);
    }

    public function delete(string $id, ?RequestOptions $options = null): Deleted
    {
        $response = $this->call(Operation::DeleteWebhookEndpoint, ['endpoint' => $id], options: $options);

        return Deleted::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListWebhookEndpointsQuery  $params
     * @return Page<WebhookEndpoint>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListWebhookEndpoints, [], $params, WebhookEndpoint::fromReader(...), $options);
    }

    /**
     * Every webhook endpoint, fetching pages as the loop reaches them.
     *
     * @param  ListWebhookEndpointsQuery  $params
     * @return Generator<int, WebhookEndpoint, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListWebhookEndpoints, [], $params, WebhookEndpoint::fromReader(...), static fn (WebhookEndpoint $endpoint): string => $endpoint->id, $options);
    }
}
