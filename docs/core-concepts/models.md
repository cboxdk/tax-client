---
title: Models
weight: 21
description: Readonly models generated from the OpenAPI spec, and how they stay forward-compatible.
---

# Models

`bin/generate.php` reads the OpenAPI spec and writes `src/Generated`: a readonly
class per response object, a string-backed enum per enum, the operation table,
and PHPStan shapes for request bodies. Do not edit these files. Run `composer generate`.

- **Amounts and rates are strings.** `"19.99"` stays `"19.99"`. Use `bcmath` or a
  money library for arithmetic.
- **Unknown enum values do not break parsing.** A property typed
  `CalculationLineTreatment|string` holds the enum case when the SDK knows the
  value, and the plain string when the API has added a value since.
- **Unknown fields are kept.** `$model->raw` is the object as decoded, and
  `toArray()` returns the known fields over it.
- **`$model->meta`** (on the object a call returns) has `status`, `requestId`,
  `idempotentReplayed` and `apiVersion`.
- A required field that is missing or of the wrong type throws
  `UnexpectedResponseException` with its path (`Calculation.lines[0].rate`).

Request bodies are arrays shaped like the API's JSON. Their PHPStan types are in
`Generated\RequestShapes`, so static analysis catches a misspelled field.
