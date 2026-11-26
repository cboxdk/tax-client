---
title: Webhook signatures
weight: 51
description: How X-Cbox-Signature is computed and checked.
---

# Webhook signatures

Cbox Tax signs each delivery:

```
X-Cbox-Signature: t=<unix seconds>,v1=<hex HMAC-SHA256 of "{t}.{raw body}">
```

The HMAC key is the endpoint's secret, the whole `whsec_…` string.
`WebhookVerifier::verify()`:

- parses `t` and every `v1` (a header may carry several),
- rejects a `t` more than `tolerance` seconds (default 300) from now in either direction,
- compares with `hash_equals` against every secret you pass,
- returns the parsed `Event`, or throws `WebhookSignatureException`.

The timestamp is part of the signed string, so a captured delivery cannot be
replayed after the tolerance window. `X-Cbox-Timestamp` is not signed, and the
verifier ignores it. Verify the raw body: a body decoded and re-encoded by a
framework will not match.
