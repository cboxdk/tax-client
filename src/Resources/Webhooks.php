<?php

declare(strict_types=1);

namespace Cbox\TaxClient\Resources;

use Cbox\TaxClient\Exceptions\WebhookSignatureException;
use Cbox\TaxClient\Generated\Models\Event;
use Cbox\TaxClient\Webhooks\WebhookVerifier;

/**
 * Receiving webhooks. Makes no API calls.
 */
class Webhooks
{
    /**
     * Verify a delivery's `X-Cbox-Signature` and return its event.
     *
     * @param  string|list<string>  $secrets
     *
     * @throws WebhookSignatureException
     */
    public function verify(string $payload, string $signatureHeader, string|array $secrets, int $tolerance = WebhookVerifier::DEFAULT_TOLERANCE, ?int $now = null): Event
    {
        return WebhookVerifier::verify($payload, $signatureHeader, $secrets, $tolerance, $now);
    }
}
