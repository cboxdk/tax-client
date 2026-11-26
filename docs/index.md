---
title: Overview
weight: 0
description: The PHP client for the Cbox Tax API. Typed models, safe retries, and webhook verification.
---

# Cbox Tax PHP

A client for the Cbox Tax API, which calculates VAT, GST and US sales tax for a
basket and explains every line.

The mental model is short:

- `new CboxTax(apiKey: …)` gives you one property per API resource
  (`$tax->calculations`, `$tax->transactions`, …).
- Calls take arrays shaped like the API's JSON and return readonly models generated
  from the OpenAPI spec. Amounts are strings.
- Failures are exceptions, one per error type. Writes are idempotent and retried
  where that is safe.

## Sections

- [Quickstart](quickstart.md): from zero to a finalized transaction.
- [Requirements](requirements.md)
- [Getting started](getting-started/_index.md): installation and testing.
- [Core concepts](core-concepts/_index.md): models, errors, retries, pagination.
- [Cookbook](cookbook/_index.md): webhooks, imports, refusals.
- [Extension points](extension-points/_index.md): transports and the sleeper.
- [Security](security/_index.md): webhook signatures and secrets.
