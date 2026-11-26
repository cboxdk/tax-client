<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Health;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Http\HttpResponse;
use Cbox\TaxClient\RequestOptions;

/**
 * The API about itself: health and its own OpenAPI document.
 */
class Meta extends ApiResource
{
    /**
     * Whether this server can calculate. A server with no tax release installed
     * answers 503 with the same body, `status: unavailable`; that is returned, not
     * thrown, and not retried.
     */
    public function health(?RequestOptions $options = null): Health
    {
        $response = $this->requestor->request(
            Operation::GetHealth,
            options: $options,
            acceptError: static fn (HttpResponse $r): bool => $r->status === 503 && ($r->json()['object'] ?? null) === 'health',
        );

        return Health::fromArray($response->body, $response->meta);
    }

    /**
     * The OpenAPI 3.1 document this server serves, decoded.
     *
     * @return array<mixed>
     */
    public function openApi(?RequestOptions $options = null): array
    {
        return $this->call(Operation::GetOpenApi, options: $options)->body;
    }
}
