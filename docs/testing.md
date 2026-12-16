# Testing

- **Syntax (PHP 8.1):** from the repo root, `bash scripts/lint-php.sh`. CI runs this on PHP 8.1.
- **Catalog:** `php scripts/check-catalog.php` — header version, `WPLAND_PT_VERSION`, readme Stable tag, `package.json`, `AI-GUIDE.md` `Plugin-Version`, hook names, WPLand Core pin, embedded `lib/wpland-core/bridge.php` and `metadata.php` version, no `Requires Plugins: wpland-core`, no hardcoded main filename, page/REST capability constant. `product.json` must not carry a conflicting `version` (the schema forbids the field).
- **Unit** (no WordPress): `cd wpland-plugin-template && composer install && composer test`. WPLand Core symbols used by PHPStan live in `tests/stubs/wpland-core.php`. Do not load that stub in a process that also loads the real WPLand Core plugin.
- **Static analysis / style:** `composer phpstan`, `composer phpcs` (WPCS 3.4).
- **Admin bundle:** `cd wpland-plugin-template && npm ci && npm run build`. CI runs that build, `node admin/harness/check-reset.mjs`, and `git diff --exit-code -- assets/admin`.
- **wp-admin style harness:** `wpland-plugin-template/admin/harness/preview.html` loads WordPress 7.1.4 `common.css`, `forms.css`, `buttons.css`, and the RTL twins, then the built admin bundle. Serve the plugin directory (`python3 -m http.server` inside `wpland-plugin-template/`) and open `/admin/harness/preview.html`. The check script fails CI if the orange tokens or the unlayered reset disappear from `assets/admin/admin.css`. The CSS fixtures are GPL copies for this harness only; `.distignore` keeps `admin/` out of the zip.
- **Embedded boot:** `composer test` includes a case that loads `lib/wpland-core` with WordPress function stubs and no standalone provider. `wpland_core_framework_loaded` must be `0.3.0`, and `WPLand\Core\Foundation\Bootstrap\PluginBootstrap` must exist.
- **In a real WordPress:** from the repo root `npx @wordpress/env start` (uses `.wp-env.json`). The embedded copy is enough; do not install a separate WPLand Core unless you are testing the standalone-provider path. Admin / password on http://localhost:8888.
- **Plugin Check:** runs on PRs to `dev`/`main` (`.github/workflows/plugin-check.yml`) together with the PHP 8.1 lint and catalog check.
- **Demo in the browser:** `dev/wp-env` for WordPress Playground (replace the zip URL with a public release zip). The playground also needs WPLand Core.
- Integration tests: add the WordPress test suite via wp-env and a second PHPUnit suite. Do not boot those tests with `tests/stubs/wpland-core.php` loaded.
