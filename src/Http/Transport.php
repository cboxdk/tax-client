<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Http;

use Cbox\TaxClient\Exceptions\ConnectionException;

/**
 * Sends one HTTP request and returns whatever the server answered, any status.
 *
 * It does not retry, parse, or throw on 4xx/5xx: the client does that. It throws
 * ConnectionException only when there is no response at all (DNS, TLS, refused
 * connection, timeout).
 */
interface Transport
{
    /**
     * @throws ConnectionException
     */
    public function send(HttpRequest $request): HttpResponse;
}
