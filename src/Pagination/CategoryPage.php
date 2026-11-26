<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Pagination;

use Cbox\TaxClient\Generated\Models\Category;
use Cbox\TaxClient\Http\ApiResponse;
use Cbox\TaxClient\ResponseMeta;
use Cbox\TaxClient\Support\Reader;

/**
 * The category register: every category, not paginated, with the cadastre release
 * it was read from.
 *
 * @extends Page<Category>
 */
readonly class CategoryPage extends Page
{
    /**
     * @param  list<Category>  $data
     * @param  array<mixed>  $raw
     */
    public function __construct(
        array $data = [],
        public ?string $release = null,
        bool $hasMore = false,
        string $url = '',
        array $raw = [],
        ?ResponseMeta $meta = null,
    ) {
        parent::__construct($data, $hasMore, $url, $raw, $meta);
    }

    public static function fromCategories(ApiResponse $response): self
    {
        $reader = new Reader($response->body, 'CategoryList');

        return new self(
            data: $reader->list('data', Category::fromReader(...)),
            release: $reader->nullableString('release'),
            hasMore: $reader->bool('has_more'),
            url: $reader->string('url'),
            raw: $response->body,
            meta: $response->meta,
        );
    }
}
