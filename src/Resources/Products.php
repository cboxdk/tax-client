<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Deleted;
use Cbox\TaxClient\Generated\Models\Product;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Saved products: a SKU with its tax category and commodity code, used by id on
 * a calculation line.
 *
 * @phpstan-import-type ProductCreate from RequestShapes
 * @phpstan-import-type ProductUpdate from RequestShapes
 * @phpstan-import-type ListProductsQuery from RequestShapes
 */
class Products extends ApiResource
{
    /**
     * @param  ProductCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Product
    {
        $response = $this->call(Operation::CreateProduct, json: $params, options: $options);

        return Product::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Product
    {
        $response = $this->call(Operation::GetProduct, ['product' => $id], options: $options);

        return Product::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ProductUpdate  $params
     */
    public function update(string $id, array $params, ?RequestOptions $options = null): Product
    {
        $response = $this->call(Operation::UpdateProduct, ['product' => $id], json: $params, options: $options);

        return Product::fromArray($response->body, $response->meta);
    }

    public function delete(string $id, ?RequestOptions $options = null): Deleted
    {
        $response = $this->call(Operation::DeleteProduct, ['product' => $id], options: $options);

        return Deleted::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListProductsQuery  $params
     * @return Page<Product>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListProducts, [], $params, Product::fromReader(...), $options);
    }

    /**
     * Every product, fetching pages as the loop reaches them.
     *
     * @param  ListProductsQuery  $params
     * @return Generator<int, Product, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListProducts, [], $params, Product::fromReader(...), static fn (Product $product): string => $product->id, $options);
    }
}
