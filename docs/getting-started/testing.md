---
title: Testing
weight: 12
description: Test code that calls Cbox Tax with FakeTransport and FakeSleeper.
---

# Testing

`FakeTransport` answers from a queue and records every request. `FakeSleeper`
records retry delays instead of waiting. This package's own tests use both.

```php
use Cbox\TaxClient\CboxTax;
use Cbox\TaxClient\Testing\FakeSleeper;
use Cbox\TaxClient\Testing\FakeTransport;

$transport = new FakeTransport;
$tax = new CboxTax(apiKey: 'sk_test_fake', transport: $transport, sleeper: new FakeSleeper);

$transport->pushJson(201, $calculationJson);
$transport->pushError(422, 'refused', 'A US address needs a state.', ['param' => 'customer.address.subdivision']);
$transport->pushConnectionError();

// … run your code …

$transport->lastRequest()->json();              // the body that was sent
$transport->lastRequest()->header('Idempotency-Key');
$transport->assertSentCount(3);
```

Use `fallback(fn (HttpRequest $r) => …)` to answer every request that has no queued
response. It works like a stub server.
