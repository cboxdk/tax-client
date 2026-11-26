<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\RegisterLicence as Licence;
use Cbox\TaxClient\Generated\Models\RegisterLicenceReport;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;

/**
 * Register licence standing and monthly seller reports.
 *
 * @phpstan-import-type ListRegisterLicenceReportsQuery from RequestShapes
 * @phpstan-import-type CreateRegisterLicenceReportBody from RequestShapes
 */
class RegisterLicence extends ApiResource
{
    public function retrieve(?RequestOptions $options = null): Licence
    {
        $response = $this->call(Operation::GetRegisterLicence, options: $options);

        return Licence::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListRegisterLicenceReportsQuery  $params
     * @return Page<RegisterLicenceReport>
     */
    public function reports(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListRegisterLicenceReports, [], $params, RegisterLicenceReport::fromReader(...), $options);
    }

    /** @param CreateRegisterLicenceReportBody $params */
    public function report(array $params, ?RequestOptions $options = null): RegisterLicenceReport
    {
        $response = $this->call(Operation::CreateRegisterLicenceReport, json: $params, options: $options);

        return RegisterLicenceReport::fromArray($response->body, $response->meta);
    }
}
