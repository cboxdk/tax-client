<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\RequestOptions;

/**
 * What the server's register release can answer: the facts a calculation can state,
 * and the coverage per US state, for the margin scheme and for the small-business
 * exemption.
 *
 * @phpstan-import-type ListFactsQuery from RequestShapes
 * @phpstan-import-type ListCoverageQuery from RequestShapes
 */
class Lookups extends ApiResource
{
    /**
     * The facts a calculation's `facts` can state, such as
     * `margin.acquiredWithoutDeductibleVat`. `['prefix' => 'delivery.']` narrows the list.
     *
     * @param  ListFactsQuery  $params
     * @return array<mixed> the list envelope: `data` holds the facts
     */
    public function facts(array $params = [], ?RequestOptions $options = null): array
    {
        return $this->call(Operation::ListFacts, [], $params, options: $options)->body;
    }

    /**
     * What a calculation can answer today: `data` per US state, `margin_scheme` and
     * `small_business_exemption` per country. `['state' => 'US-TX']` narrows the states.
     *
     * @param  ListCoverageQuery  $params
     * @return array<mixed>
     */
    public function coverage(array $params = [], ?RequestOptions $options = null): array
    {
        return $this->call(Operation::ListCoverage, [], $params, options: $options)->body;
    }
}
