---
title: Quickstart
weight: 1
description: Calculate a basket, finalize it, reverse it, and verify a webhook.
---

# Quickstart

```bash
composer require cboxdk/tax-client
```

```php
use Cbox\TaxClient\CboxTax;

$tax = new CboxTax(apiKey: getenv('CBOXTAX_API_KEY'));

$seller = $tax->sellers->create([
    'name' => 'Nordic Books ApS',
    'country' => 'DK',
    'default_currency' => 'DKK',
]);

$calculation = $tax->calculations->create([
    'seller' => $seller->id,
    'customer' => ['type' => 'consumer', 'address' => ['country' => 'DK']],
    'currency' => 'DKK',
    'lines' => [['id' => 'line-1', 'amount' => '100.00']],
]);

$transaction = $tax->calculations->finalize($calculation->id, ['reference' => 'INV-1']);
$reversal = $tax->transactions->reverse($transaction->id);
```

A test key (`sk_test_…`) acts in test; a live key in live. They never share data.

To receive webhooks, see [Verify webhooks](cookbook/verify-webhooks.md).
