# Agent guide — WPLand Plugin Template

Internal development notes for AI coding agents working on this repository.

## Identity

- Plugin folder / slug / text domain: `wpland-plugin-template`
- Namespace: `WPLand\PluginTemplate` (+ `App` for `app/`)
- Prefix: `wpland_pt_` / `WPLAND_PT_*`
- REST: `wpland-pt/v1` via `WPLAND_PT_REST_NAMESPACE` (not `slug/v1`)
- Core: `lib/wpland-core`, `CoreBridgeV1`, pin `WPLAND_PT_CORE_MIN` / `WPLAND_PT_CORE_BELOW`

When scaffolding a **new** product from this template, use placeholders `wpland-<slug>`, `WPLand\<Product>`, `wpland_<abbr>_` / `WPLAND_<ABBR>_`, `wpland-<abbr>/v1`.

## Admin UI

React admin in `admin/` uses shadcn/ui (MIT) with Tailwind, built into `assets/admin`.

## Commands

- PHP: `cd wpland-plugin-template && composer install && composer lint && composer phpcs && composer phpstan && composer test`
- Admin: `cd wpland-plugin-template && npm ci && npm run typecheck && npm run build && npm run build:strict`
- Catalog: `php scripts/check-catalog.php`
- Forbidden terms: `php scripts/check-forbidden-terms.php`
- i18n: `npm run i18n` / `npm run i18n:check`
- Core bump: `./scripts/update-wpland-core.sh <path>`

## Quality rules

- PHP >= 8.1, WordPress >= 6.8, WPLand Core within `CORE_MIN` .. `CORE_BELOW`.
- Escape late, sanitize input, nonce + capability on every state change.
- Never hard-code a currency. Read it with `get_woocommerce_currency()` / `wc_price()` / `get_woocommerce_currency_symbol()` in PHP, pass it to the admin app through the `wplandPtAdmin.currency` config.
- English source strings only; text domain = slug.
- wpland.org syncs the latest GitHub Release.

## Do not ship

`docs/`, `data/`, `design/`, `research/`, `scripts/`, `dev/`, `admin/` source, `tests/`, `bin/`, `node_modules/`, `*.map`, `development/`.
