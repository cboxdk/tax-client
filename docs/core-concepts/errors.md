---
title: Errors
weight: 22
description: The exception hierarchy and what each error carries.
---

# Errors

Every exception extends `CboxTaxException`, which exposes `type`, `detail`,
`httpStatus`, `param`, `docs`, `requestId`, `raw()` (the `error` object) and the
response headers. `errorType()` returns the `ErrorType` enum, or null for a type
this SDK version does not know.

The subclasses and their extra fields:

- `RefusedException` (422): `reason`, `remedy`, `callerCanClose`. A refusal is a
  question the API will not guess at. Fix the request; never retry it unchanged.
- `IdempotencyException` (409): `isInProgress()`, `isConflict()`, and `transaction`
  when an invoice reference already belongs to a transaction.
- `RateLimitException` (429): `retryAfter`.
- `PermissionException` (403): `requiredScope`.
- `PlanLimitException` (402): `meter`.
- `TaxIdUnverifiedException` (503): `source` (`vies`, `hmrc`, `abn`).
- `ServiceUnavailableException`, `ApiException` (5xx), `NotFoundException`,
  `AuthenticationException`, `InvalidRequestException`.
- `ConnectionException`: no response at all.

An unknown type maps by HTTP status. A body that is not JSON, such as a proxy's
HTML 502, still produces a typed exception with the `Request-Id` header.
