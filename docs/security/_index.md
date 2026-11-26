---
title: Security
weight: 50
description: Webhook signatures, secrets, and what this package does and does not protect.
---

# Security

- [Webhook signatures](webhook-signatures.md)

Keep API keys and webhook secrets out of source control. A publishable key
(`pk_…`) has fewer scopes than a secret key. Use it where the key could leak.
