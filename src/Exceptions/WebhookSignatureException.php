<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Exceptions;

/**
 * A webhook failed verification: the `X-Cbox-Signature` header was missing or
 * malformed, its timestamp outside the tolerance, or no signature matched any of
 * the secrets. Answer the delivery with a 400 and do not act on it.
 */
class WebhookSignatureException extends CboxTaxException
{
    public function __construct(string $detail)
    {
        parent::__construct($detail, 'webhook_signature');
    }
}
