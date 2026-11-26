<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Calculation;
use Cbox\TaxClient\Generated\Models\Transaction;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\RequestOptions;

/**
 * Calculations: tax for a basket, line by line, with the reason and the source
 * for every rate. A calculation is a preview; finalize it to record the sale.
 *
 * @phpstan-import-type CalculationCreate from RequestShapes
 * @phpstan-import-type FinalizeCreate from RequestShapes
 */
class Calculations extends ApiResource
{
    /**
     * Calculate a basket. A question the API will not guess at (a US address with
     * no state, say) is a RefusedException naming the field that would answer it.
     *
     * @param  CalculationCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Calculation
    {
        $response = $this->call(Operation::CreateCalculation, json: $params, options: $options);

        return Calculation::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Calculation
    {
        $response = $this->call(Operation::GetCalculation, ['calculation' => $id], options: $options);

        return Calculation::fromArray($response->body, $response->meta);
    }

    /**
     * Record a calculation as a sale under an invoice reference. Finalizing again
     * with the same reference returns the same transaction (`$transaction->meta->status`
     * is 200 rather than 201).
     *
     * @param  FinalizeCreate  $params
     */
    public function finalize(string $id, array $params, ?RequestOptions $options = null): Transaction
    {
        $response = $this->call(Operation::FinalizeCalculation, ['calculation' => $id], json: $params, options: $options);

        return Transaction::fromArray($response->body, $response->meta);
    }
}
