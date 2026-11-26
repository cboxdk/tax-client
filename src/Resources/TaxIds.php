<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Company;
use Cbox\TaxClient\Generated\Models\TaxIdCheck;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\RequestOptions;

/**
 * VAT and GST number checks against VIES, HMRC or ABN Lookup.
 *
 * @phpstan-import-type ValidateTaxIdBody from RequestShapes
 */
class TaxIds extends ApiResource
{
    /**
     * Check a number. `invalid` is an answer; a registry that cannot answer is a
     * TaxIdUnverifiedException (retried automatically first).
     *
     * @param  ValidateTaxIdBody  $params
     */
    public function validate(array $params, ?RequestOptions $options = null): TaxIdCheck
    {
        $response = $this->call(Operation::ValidateTaxId, json: $params, options: $options);

        return TaxIdCheck::fromArray($response->body, $response->meta);
    }

    /**
     * What the register behind a number holds about the company, to fill in a form. A field the
     * register withholds is null; a registry that cannot answer is a TaxIdUnverifiedException.
     */
    public function lookupCompany(string $taxId, ?string $country = null, ?RequestOptions $options = null): Company
    {
        $query = $country === null ? ['tax_id' => $taxId] : ['tax_id' => $taxId, 'country' => $country];
        $response = $this->call(Operation::LookupCompany, query: $query, options: $options);

        return Company::fromArray($response->body, $response->meta);
    }
}
