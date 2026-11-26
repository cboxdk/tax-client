<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Pagination;

use ArrayIterator;
use Cbox\TaxClient\Http\ApiResponse;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;
use Closure;
use Countable;
use IteratorAggregate;

/**
 * One page of a list: newest first, `hasMore` when there is another. Iterate it
 * directly, or use the resource's `all()` to walk every page.
 *
 * @template T
 *
 * @implements IteratorAggregate<int, T>
 */
readonly class Page implements Countable, IteratorAggregate
{
    /**
     * @param  list<T>  $data
     * @param  array<mixed>  $raw  The response exactly as decoded.
     */
    public function __construct(
        public array $data = [],
        public bool $hasMore = false,
        public string $url = '',
        public array $raw = [],
        public ?ResponseMeta $meta = null,
    ) {}

    /**
     * @template TItem
     *
     * @param  Closure(Reader): TItem  $item
     * @return self<TItem>
     */
    public static function fromResponse(ApiResponse $response, Closure $item): self
    {
        $reader = new Reader($response->body, 'List');

        return new self(
            data: $reader->list('data', $item),
            hasMore: $reader->bool('has_more'),
            url: $reader->string('url'),
            raw: $response->body,
            meta: $response->meta,
        );
    }

    public function requestId(): ?string
    {
        return $this->meta?->requestId;
    }

    /**
     * @return T|null
     */
    public function last(): mixed
    {
        return $this->data === [] ? null : $this->data[array_key_last($this->data)];
    }

    public function count(): int
    {
        return count($this->data);
    }

    /**
     * @return ArrayIterator<int, T>
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->data);
    }
}
