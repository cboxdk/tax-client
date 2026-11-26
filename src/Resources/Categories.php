<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Generated\Operation;
use Cbox\TaxClient\Pagination\CategoryPage;
use Cbox\TaxClient\RequestOptions;

/**
 * The tax category register: the keys a calculation line's `category` takes.
 */
class Categories extends ApiResource
{
    /**
     * Every category, with the cadastre release it was read from. Not paginated.
     */
    public function list(?RequestOptions $options = null): CategoryPage
    {
        return CategoryPage::fromCategories($this->call(Operation::ListCategories, options: $options));
    }
}
