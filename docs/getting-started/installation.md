---
title: Installation
weight: 11
description: Install the package and the client options.
---

# Installation

```bash
composer require cboxdk/tax-client
```

```php
use Cbox\TaxClient\CboxTax;

$tax = new CboxTax(
    apiKey: getenv('CBOXTAX_API_KEY'),  // sk_test_…, sk_live_…, pk_…, or a Cbox ID access token
    environment: null,                  // 'test' | 'live': only for a Cbox ID token
    baseUrl: 'https://api.cboxtax.com',
    timeout: 60.0,                      // seconds per attempt
    maxRetries: 2,
    autoIdempotencyKeys: true,
);
```

Create one client and reuse it. It holds no per-request state.

The client sends `Cboxtax-Version` with the API version it was generated from,
so a newer API version does not change the responses your code parses. Pass
`apiVersion:` to choose another.
