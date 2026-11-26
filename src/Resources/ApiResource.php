<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Http\ApiResponse;
use Cbox\TaxClient\Http\Requestor;
use Cbox\TaxClient\Pagination\Page;
use Cbox\TaxClient\RequestOptions;
use Cbox\TaxClient\Support\Reader;
use Closure;
use Generator;

/**
 * What every resource shares: one Requestor, and the list/auto-paging plumbing.
 */
abstract class ApiResource
{
    public function __construct(protected readonly Requestor $requestor) {}

    /**
     * @param  array<string, string>  $path
     * @param  array<mixed>  $query
     * @param  array<mixed>|null  $json
     */
    protected function call(Operation $operation, array $path = [], array $query = [], ?array $json = null, ?RequestOptions $options = null): ApiResponse
    {
        return $this->requestor->request($operation, $path, $query, $json, null, $options);
    }

    /**
     * @template T
     *
     * @param  array<string, string>  $path
     * @param  array<mixed>  $query
     * @param  Closure(Reader): T  $item
     * @return Page<T>
     */
    protected function page(Operation $operation, array $path, array $query, Closure $item, ?RequestOptions $options): Page
    {
        return Page::fromResponse($this->call($operation, $path, $query, null, $options), $item);
    }

    /**
     * Every item of a list, page after page, following `starting_after` with the
     * last id seen while `has_more` says there is more. Pages are fetched lazily,
     * as the loop reaches them.
     *
     * @template T
     *
     * @param  array<string, string>  $path
     * @param  array<mixed>  $query
     * @param  Closure(Reader): T  $item
     * @param  Closure(T): string  $id
     * @return Generator<int, T, mixed, void>
     */
    protected function autoPage(Operation $operation, array $path, array $query, Closure $item, Closure $id, ?RequestOptions $options): Generator
    {
        while (true) {
            $page = $this->page($operation, $path, $query, $item, $options);

            foreach ($page->data as $object) {
                yield $object;
            }

            $last = $page->last();

            if (! $page->hasMore || $last === null) {
                return;
            }

            $query['starting_after'] = $id($last);
        }
    }
}
