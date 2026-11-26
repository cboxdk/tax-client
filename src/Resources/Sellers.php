<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Seller;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Sellers: the businesses that issue invoices, with their home country, currency
 * and ship-from locations.
 *
 * @phpstan-import-type SellerCreate from RequestShapes
 * @phpstan-import-type SellerUpdate from RequestShapes
 * @phpstan-import-type ListSellersQuery from RequestShapes
 */
class Sellers extends ApiResource
{
    /**
     * @param  SellerCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Seller
    {
        $response = $this->call(Operation::CreateSeller, json: $params, options: $options);

        return Seller::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Seller
    {
        $response = $this->call(Operation::GetSeller, ['seller' => $id], options: $options);

        return Seller::fromArray($response->body, $response->meta);
    }

    /**
     * @param  SellerUpdate  $params
     */
    public function update(string $id, array $params, ?RequestOptions $options = null): Seller
    {
        $response = $this->call(Operation::UpdateSeller, ['seller' => $id], json: $params, options: $options);

        return Seller::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListSellersQuery  $params
     * @return Page<Seller>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListSellers, [], $params, Seller::fromReader(...), $options);
    }

    /**
     * Every seller, fetching pages as the loop reaches them.
     *
     * @param  ListSellersQuery  $params
     * @return Generator<int, Seller, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListSellers, [], $params, Seller::fromReader(...), static fn (Seller $seller): string => $seller->id, $options);
    }
}
