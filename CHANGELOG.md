# Changelog

All notable changes to this package are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package uses
[Semantic Versioning](https://semver.org/).

## [0.2.0] - 2026-12-07

### Added

- `Charge` and `charges` on a calculation line and on the calculation, and the calculation's `payable`:
  deposits (Danish pant, German Pfand), carrier-bag and single-use plastic levies charged beside
  the price, with the VAT inside each (`included_tax`). Absent on calculations made before
  2026-12-07, so they are optional.

## [0.1.0] - 2026-11-26

### Changed

- The API's ids for products, webhook endpoints, events, imports, reversals, monitoring measurements and audit
  events carry Tax's own prefixes since 2026-11-26 (`txprd_`, `txwhe_`, `txevt_`, `tximp_`, `txrev_`, `txmon_`,
  `txaud_`). The SDK passes ids through unchanged, so no code changes; ids stored with the old prefix still work
  until 2027-01-15. Rewrite them by putting `tx` in front.

### Added

- `$client->registerLicence->retrieve()`, `->reports()` and `->report()` read licence standing, list reports,
  and submit or correct a monthly seller report.
- `$client->lookups->facts()` and `->coverage()`: the facts a calculation can state, and what a calculation can
  answer per US state and for the margin scheme and the small-business exemption.
- Models and enums for the margin scheme (`MarginSchemeResult`, `MarginGoods`, `MarginMethod`, the `margin_scheme`
  treatment, `taxShownOnInvoice`), the `small_business` registration scheme and the `eu_sme` monitoring regime.
- A calculation line's `net` and `tax` are nullable: null for a margin sale under the per-period method, which has
  no VAT figure of its own.

- First release of the Cbox Tax PHP client, generated from API version `2026-09-23`.
- `CboxTax` client with a resource for each of the API's 55 operations: calculations, transactions and reversals,
  sellers and registrations, customers, products, tax-ID validation, webhook endpoints, events, audit events,
  imports, reports, monitoring, categories, health and the OpenAPI document.
- Readonly response models, enums, the operation table and PHPStan request shapes, generated from the OpenAPI
  spec by `bin/generate.php`. `composer check-spec` fails when they are stale.
- Automatic UUID v4 `Idempotency-Key` on writes. Retries with exponential backoff and jitter, `Retry-After`
  handling, and byte-identical multipart bodies across retries.
- An exception for each API error type, carrying `requestId`, `param`, `docs`, and the fields specific to that type.
- Pagination with `Page` and lazy `all()` generators.
- `WebhookVerifier` for `X-Cbox-Signature` (HMAC-SHA256, timestamp tolerance, several secrets during rotation).
- `CurlTransport` (default), `Psr18Transport`, and `Testing\FakeTransport` / `Testing\FakeSleeper`.
