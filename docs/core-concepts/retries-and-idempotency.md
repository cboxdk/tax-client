---
title: Retries and idempotency
weight: 23
description: Which requests are retried, when, and how the idempotency key makes that safe.
---

# Retries and idempotency

The API stores the first answer to a write under its `Idempotency-Key` for 24
hours. The same key and body return that answer again. The same key with a
different body is a 409.

The client relies on that:

1. Every POST, PATCH and DELETE gets a UUID v4 key unless you pass
   `RequestOptions(idempotencyKey: …)`. Turn this off with `autoIdempotencyKeys: false`.
2. The request is built once. Every retry sends the same key and the same bytes,
   including multipart uploads, whose boundary is derived from the key.
3. Only GETs and writes with a key are retried, on: a connection failure, a 429,
   a 409 `idempotency_in_progress`, or a 5xx other than `service_misconfigured`.
4. The wait is `Retry-After` for a 429 (at most 60s). Otherwise it is exponential
   backoff (0.5s, 1s, 2s, … capped at 8s), each scaled by a random factor in [0.5, 1].

`maxRetries` (default 2) is the number of retries after the first attempt. Set it
per call with `RequestOptions(maxRetries: …)`.

Use your own key (an order id, say) when a write may be retried from somewhere
else, such as a queue job that runs twice.
