<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Report;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\RequestOptions;

/**
 * Reports are built in the background: create one, then retrieve it until its
 * status is `ready` and fetch `download_url` (valid for 15 minutes).
 *
 * @phpstan-import-type CreateReportBody from RequestShapes
 */
class Reports extends ApiResource
{
    /**
     * @param  CreateReportBody  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Report
    {
        $response = $this->call(Operation::CreateReport, json: $params, options: $options);

        return Report::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Report
    {
        $response = $this->call(Operation::GetReport, ['report' => $id], options: $options);

        return Report::fromArray($response->body, $response->meta);
    }
}
