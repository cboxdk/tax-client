---
title: Requirements
weight: 2
description: PHP version, extensions, and optional packages the resolver enforces.
---

# Requirements

From `composer.json`:

| Requirement | Constraint |
| --- | --- |
| PHP | `^8.4` |
| `ext-curl` | `*` |
| `ext-json` | `*` |

There are no third-party runtime dependencies.

## Optional

`Http\Psr18Transport` uses `psr/http-client` `^1.0`, `psr/http-factory` `^1.0` and
`psr/http-message` `^1.1 || ^2.0`. Any PSR-18 client you already use installs them.

## Development

| Tool | Constraint |
| --- | --- |
| `pestphp/pest` | `^4.0 \|\| ^5.0` |
| `phpstan/phpstan` | `^2.1` |
| `laravel/pint` | `^1.18` |
| `nyholm/psr7` | `^1.8` |
