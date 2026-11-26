<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use Cbox\TaxClient\ResponseMeta;

/**
 * A successful response: the decoded JSON body and what the headers said.
 *
 * @internal
 */
readonly class ApiResponse
{
    /**
     * @param  array<mixed>  $body
     */
    public function __construct(
        public array $body,
        public ResponseMeta $meta,
    ) {}
}
