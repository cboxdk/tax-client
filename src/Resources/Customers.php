<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Customer;
use Cbox\TaxClient\Generated\Models\Deleted;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Saved customers: an address, a VAT number and exemptions, used by id in a
 * calculation instead of sending them inline every time.
 *
 * @phpstan-import-type CustomerCreate from RequestShapes
 * @phpstan-import-type CustomerUpdate from RequestShapes
 * @phpstan-import-type ListCustomersQuery from RequestShapes
 */
class Customers extends ApiResource
{
    /**
     * @param  CustomerCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Customer
    {
        $response = $this->call(Operation::CreateCustomer, json: $params, options: $options);

        return Customer::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Customer
    {
        $response = $this->call(Operation::GetCustomer, ['customer' => $id], options: $options);

        return Customer::fromArray($response->body, $response->meta);
    }

    /**
     * @param  CustomerUpdate  $params
     */
    public function update(string $id, array $params, ?RequestOptions $options = null): Customer
    {
        $response = $this->call(Operation::UpdateCustomer, ['customer' => $id], json: $params, options: $options);

        return Customer::fromArray($response->body, $response->meta);
    }

    public function delete(string $id, ?RequestOptions $options = null): Deleted
    {
        $response = $this->call(Operation::DeleteCustomer, ['customer' => $id], options: $options);

        return Deleted::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListCustomersQuery  $params
     * @return Page<Customer>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListCustomers, [], $params, Customer::fromReader(...), $options);
    }

    /**
     * Every customer, fetching pages as the loop reaches them.
     *
     * @param  ListCustomersQuery  $params
     * @return Generator<int, Customer, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListCustomers, [], $params, Customer::fromReader(...), static fn (Customer $customer): string => $customer->id, $options);
    }
}
