---
title: Verify webhooks
weight: 31
description: Check X-Cbox-Signature and read the event.
---

# Verify webhooks

```php
use Cbox\TaxClient\Exceptions\WebhookSignatureException;
use Cbox\TaxClient\Generated\Enums\EventType;
use Cbox\TaxClient\Webhooks\WebhookVerifier;

try {
    $event = WebhookVerifier::verify(
        payload: file_get_contents('php://input'),          // the raw body
        signatureHeader: $_SERVER['HTTP_X_CBOX_SIGNATURE'] ?? '',
        secrets: getenv('CBOXTAX_WEBHOOK_SECRET'),         // whsec_…
    );
} catch (WebhookSignatureException) {
    http_response_code(400);
    exit;
}

match ($event->type) {
    EventType::TransactionCreated => handleTransaction($event->data->object),
    default => null,
};
```

Pass an array of secrets while you rotate one. `X-Cbox-Event-Id` is the same as
`$event->id`. Use it to skip a delivery you have already handled.
