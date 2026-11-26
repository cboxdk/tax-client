<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Deleted;
use Cbox\TaxClient\Generated\Models\Registration;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Where a seller is registered to collect tax: a country (and a state, for the
 * US), under a scheme such as `domestic`, `oss` or `us_permit`.
 *
 * @phpstan-import-type RegistrationCreate from RequestShapes
 * @phpstan-import-type RegistrationUpdate from RequestShapes
 * @phpstan-import-type ListRegistrationsQuery from RequestShapes
 */
class Registrations extends ApiResource
{
    /**
     * @param  RegistrationCreate  $params
     */
    public function create(string $seller, array $params, ?RequestOptions $options = null): Registration
    {
        $response = $this->call(Operation::CreateRegistration, ['seller' => $seller], json: $params, options: $options);

        return Registration::fromArray($response->body, $response->meta);
    }

    /**
     * @param  RegistrationUpdate  $params
     */
    public function update(string $id, array $params, ?RequestOptions $options = null): Registration
    {
        $response = $this->call(Operation::UpdateRegistration, ['registration' => $id], json: $params, options: $options);

        return Registration::fromArray($response->body, $response->meta);
    }

    public function delete(string $id, ?RequestOptions $options = null): Deleted
    {
        $response = $this->call(Operation::DeleteRegistration, ['registration' => $id], options: $options);

        return Deleted::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListRegistrationsQuery  $params
     * @return Page<Registration>
     */
    public function list(string $seller, array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListRegistrations, ['seller' => $seller], $params, Registration::fromReader(...), $options);
    }

    /**
     * Every registration of a seller, fetching pages as the loop reaches them.
     *
     * @param  ListRegistrationsQuery  $params
     * @return Generator<int, Registration, mixed, void>
     */
    public function all(string $seller, array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListRegistrations, ['seller' => $seller], $params, Registration::fromReader(...), static fn (Registration $registration): string => $registration->id, $options);
    }
}
