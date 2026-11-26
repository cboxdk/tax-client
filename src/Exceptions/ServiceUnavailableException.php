<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * A dependency the answer needs is down (`source_unavailable`), or the deployment is misconfigured (`service_misconfigured`, not retried). 503.
 */
class ServiceUnavailableException extends ApiException {}
