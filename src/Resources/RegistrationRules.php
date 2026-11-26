<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\RegistrationForm;
use Cbox\TaxClient\Generated\Models\RegistrationRules as Rules;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\RequestOptions;

/**
 * How a duty to register arises in a jurisdiction: thresholds, presence, deadlines
 * and the law, read from the register release the server calculates with.
 *
 * @phpstan-import-type GetRegistrationRulesQuery from RequestShapes
 * @phpstan-import-type GetRegistrationFormQuery from RequestShapes
 * @phpstan-import-type GetSellerRegistrationFormQuery from RequestShapes
 */
class RegistrationRules extends ApiResource
{
    /**
     * `['country' => 'GB']`, or `['country' => 'US', 'subdivision' => 'US-TX']`.
     *
     * @param  GetRegistrationRulesQuery  $params
     */
    public function retrieve(array $params, ?RequestOptions $options = null): Rules
    {
        $response = $this->call(Operation::GetRegistrationRules, [], $params, options: $options);

        return Rules::fromArray($response->body, $response->meta);
    }

    /**
     * The JSON Schema for a scheme, such as `form('domestic', ['country' => 'GB'])`.
     *
     * @param  GetRegistrationFormQuery  $params
     */
    public function form(string $scheme, array $params, ?RequestOptions $options = null): RegistrationForm
    {
        $response = $this->call(Operation::GetRegistrationForm, ['scheme' => $scheme], $params, options: $options);

        return RegistrationForm::fromArray($response->body, $response->meta);
    }

    /**
     * The same form filled in for one seller, with `x-submit` saying where to send it.
     *
     * @param  GetSellerRegistrationFormQuery  $params
     */
    public function sellerForm(string $seller, string $scheme, array $params, ?RequestOptions $options = null): RegistrationForm
    {
        $response = $this->call(Operation::GetSellerRegistrationForm, ['seller' => $seller, 'scheme' => $scheme], $params, options: $options);

        return RegistrationForm::fromArray($response->body, $response->meta);
    }
}
