---
title: Handle a refusal
weight: 33
description: Turn a 422 refused into a question for the right person.
---

# Handle a refusal

A `RefusedException` means the API will not guess. It says what would answer the
question and whose job it is.

```php
use Cbox\TaxClient\Exceptions\RefusedException;

try {
    $calculation = $tax->calculations->create($basket);
} catch (RefusedException $e) {
    if ($e->callerCanClose) {
        // Ask the customer for the missing field, e.g. $e->param = "customer.address.subdivision".
        return askFor($e->param, $e->remedy);
    }

    // Not the customer's to fix (an unregistered jurisdiction, say): flag it for your team.
    report($e->reason, $e->detail, $e->requestId);
}
```

Never retry a refusal unchanged. It will be refused again.
