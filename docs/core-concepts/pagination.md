---
title: Pagination
weight: 24
description: Pages, cursors and auto-paging generators.
---

# Pagination

Lists are newest first, with `limit` (1–100) and `starting_after` (an id).

```php
$page = $tax->customers->list(['limit' => 50]);
$page->data;      // list<Customer>
$page->hasMore;
$page->requestId();

foreach ($tax->customers->all() as $customer) {
    // pages are fetched lazily, following starting_after
}
```

`registrations->all($sellerId)` and `transactions->allReversals($id)` page nested
lists. `monitoring->list()` and `categories->list()` are not paginated.
