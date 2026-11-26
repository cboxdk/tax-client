---
title: Transports
weight: 41
description: The Transport contract, the cURL default, the PSR-18 adapter, and the Sleeper.
---

# Transports

`Http\Transport` has one method, `send(HttpRequest): HttpResponse`. It returns any
status and throws `ConnectionException` only when there is no response. Retrying,
parsing and error mapping happen in the client, so a transport stays small.

- `CurlTransport` (the default) uses ext-curl and reuses its connection. Pass extra
  `CURLOPT_*` settings (a proxy, a CA bundle) to its constructor.
- `Psr18Transport` wraps any PSR-18 client. PSR-18 has no per-request timeout,
  so set the timeout on the client.
- `Testing\FakeTransport` is for tests.

`Http\Sleeper` controls the wait between retries. `SystemSleeper` sleeps for real.
`Testing\FakeSleeper` records the delays instead.

```php
$tax = new CboxTax(apiKey: $key, transport: new MyTransport, sleeper: new MySleeper);
```
