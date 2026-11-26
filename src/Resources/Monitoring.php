<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\MonitoringMeasurement;
use Cbox\TaxClient\Generated\Models\MonitoringMeasurementDetail;
use Cbox\TaxClient\Generated\Models\Obligation;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;

/**
 * Where each seller stands against registration thresholds (EU OSS, US economic
 * nexus). Not paginated: one page holds every measurement.
 *
 * @phpstan-import-type ListMonitoringQuery from RequestShapes
 * @phpstan-import-type ListSellerObligationsQuery from RequestShapes
 */
class Monitoring extends ApiResource
{
    /**
     * @param  ListMonitoringQuery  $params
     * @return Page<MonitoringMeasurement>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListMonitoring, [], $params, MonitoringMeasurement::fromReader(...), $options);
    }

    /**
     * One jurisdiction (`EU`, `US-TX`) for one seller, with the transactions that
     * count toward it.
     */
    public function retrieve(string $jurisdiction, string $seller, ?RequestOptions $options = null): MonitoringMeasurementDetail
    {
        $response = $this->call(Operation::GetMonitoring, ['jurisdiction' => $jurisdiction], ['seller' => $seller], options: $options);

        return MonitoringMeasurementDetail::fromArray($response->body, $response->meta);
    }

    /**
     * Per jurisdiction (`GB`, `US-TX`), what a seller must register for and by when.
     *
     * @param  ListSellerObligationsQuery  $params
     * @return Page<Obligation>
     */
    public function obligations(string $seller, array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListSellerObligations, ['seller' => $seller], $params, Obligation::fromReader(...), $options);
    }
}
