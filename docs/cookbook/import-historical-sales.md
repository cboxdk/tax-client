---
title: Import historical sales
weight: 32
description: Upload a CSV of past sales so threshold monitoring counts them.
---

# Import historical sales

```php
use Cbox\TaxClient\Generated\Enums\ImportStatus;

$import = $tax->imports->create([
    'seller' => $sellerId,
    'file' => '/path/to/sales.csv',   // or 'contents' => $csv, 'filename' => 'sales.csv'
    'dry_run' => true,                // validate only
]);

do {
    sleep(2);
    $import = $tax->imports->retrieve($import->id);
} while (in_array($import->status, [ImportStatus::Queued, ImportStatus::Validating, ImportStatus::Writing], true));

foreach ($import->errors as $error) {
    echo "Row {$error->row}: {$error->detail}\n";
}
```

The upload is built once. A retry sends the same bytes under the same idempotency key.
