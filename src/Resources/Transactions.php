<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Models\Reversal;
use Cbox\TaxClient\Generated\Models\Transaction;
use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Generated\RequestShapes;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Generator;

/**
 * Transactions: the ledger of finalized sales, and their reversals (credit notes).
 * A transaction never changes; reverse it and record a new one.
 *
 * @phpstan-import-type TransactionCreate from RequestShapes
 * @phpstan-import-type ReversalCreate from RequestShapes
 * @phpstan-import-type ListTransactionsQuery from RequestShapes
 * @phpstan-import-type ListReversalsQuery from RequestShapes
 */
class Transactions extends ApiResource
{
    /**
     * Calculate and finalize in one call.
     *
     * @param  TransactionCreate  $params
     */
    public function create(array $params, ?RequestOptions $options = null): Transaction
    {
        $response = $this->call(Operation::CreateTransaction, json: $params, options: $options);

        return Transaction::fromArray($response->body, $response->meta);
    }

    public function retrieve(string $id, ?RequestOptions $options = null): Transaction
    {
        $response = $this->call(Operation::GetTransaction, ['transaction' => $id], options: $options);

        return Transaction::fromArray($response->body, $response->meta);
    }

    /**
     * The transaction recorded under an invoice reference.
     */
    public function retrieveByReference(string $reference, ?RequestOptions $options = null): Transaction
    {
        $response = $this->call(Operation::GetTransactionByReference, ['reference' => $reference], options: $options);

        return Transaction::fromArray($response->body, $response->meta);
    }

    /**
     * @param  ListTransactionsQuery  $params
     * @return Page<Transaction>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListTransactions, [], $params, Transaction::fromReader(...), $options);
    }

    /**
     * Every transaction matching the filters, fetching pages as the loop reaches them.
     *
     * @param  ListTransactionsQuery  $params
     * @return Generator<int, Transaction, mixed, void>
     */
    public function all(array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListTransactions, [], $params, Transaction::fromReader(...), static fn (Transaction $transaction): string => $transaction->id, $options);
    }

    /**
     * Reverse a transaction: all of it (no `lines`), or per line and amount.
     *
     * @param  ReversalCreate  $params
     */
    public function reverse(string $id, array $params = [], ?RequestOptions $options = null): Reversal
    {
        $response = $this->call(Operation::CreateReversal, ['transaction' => $id], json: $params, options: $options);

        return Reversal::fromArray($response->body, $response->meta);
    }

    /**
     * The same as reverse(), under the operation's name.
     *
     * @param  ReversalCreate  $params
     */
    public function createReversal(string $id, array $params = [], ?RequestOptions $options = null): Reversal
    {
        return $this->reverse($id, $params, $options);
    }

    /**
     * @param  ListReversalsQuery  $params
     * @return Page<Reversal>
     */
    public function listReversals(string $id, array $params = [], ?RequestOptions $options = null): Page
    {
        return $this->page(Operation::ListReversals, ['transaction' => $id], $params, Reversal::fromReader(...), $options);
    }

    /**
     * Every reversal of a transaction, fetching pages as the loop reaches them.
     *
     * @param  ListReversalsQuery  $params
     * @return Generator<int, Reversal, mixed, void>
     */
    public function allReversals(string $id, array $params = [], ?RequestOptions $options = null): Generator
    {
        return $this->autoPage(Operation::ListReversals, ['transaction' => $id], $params, Reversal::fromReader(...), static fn (Reversal $reversal): string => $reversal->id, $options);
    }
}
