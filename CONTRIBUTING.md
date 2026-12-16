# Contributing

## Setup

1. Clone this repository.
2. `cd wpland-plugin-template && composer install && npm ci && npm run build`.
3. From the repo root: `php scripts/check-catalog.php`.

## Checks

- `composer lint && composer phpcs && composer phpstan && composer test`
- `npm run typecheck && npm run build && npm run build:strict`
- `npm run i18n` / `npm run i18n:check`
- `php scripts/check-forbidden-terms.php`

## Strings

English is the source language. Text domain equals the plugin slug. Run `npm run i18n` after changing strings. No translation files are shipped with this template.

## RTL

Generic WordPress RTL is supported: set admin root `dir` from `is_rtl()`, prefer logical CSS utilities (`ms-`, `me-`, `ps-`, `pe-`, `start`, `end`).

## Releases

See [docs/releasing.md](docs/releasing.md).
