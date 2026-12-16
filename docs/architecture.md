# Architecture

The shippable plugin lives in `wpland-plugin-template/`. WPLand Core (the required plugin) boots it. The Vue kit is a build-time dependency, not a runtime Composer package.

```
wpland-plugin-template.php          Headers, constants, CoreBridgeV1::consume. No business logic.
lib/wpland-core/                   Embedded WPLand Core. bridge.php selects one copy per request.
bootstrap/app.php            WPLand Core name, version constant, autoload, feature flags.
hooks/early/woocommerce.php  HPOS / blocks via WPLAND_PT_FILE, then PluginBootstrap.
pages/                       admin.php and admin-menu.php (closures). index.php there is only a directory guard.
routes/api.php               REST map. WPLand Core loads the files named in bootstrap `routing.files`, not every PHP file.
app/Controllers              HTTP: capability, nonce, validate.
app/Schemas                  JSON the admin kit renders.
app/Repositories             Options.
app/Http                     REST capability + nonce helper.
src/Text.php                 English string catalog + customer overrides. English is in languages/.
crons/                       WPLand Core cron definitions (glob; no index.php).
database/migrations          Ordered migrations (glob; no index.php).
admin/                       shadcn/ui React source. Not in the zip.
assets/admin/                Vite build and manifest. React is a WordPress external.
assets/system-font/          system fonts (OFL), handle wpland-admin-font, family WPLand Sans.
```

Boot:

1. The main file exits unless `ABSPATH` is defined, then refuses PHP older than 8.1 or WordPress older than 6.8 with a gettext notice.
2. It loads `src/Text.php` and `hooks/early/woocommerce.php`.
3. `before_woocommerce_init` declares `custom_order_tables` and `cart_checkout_blocks` for `WPLAND_PT_FILE` when WooCommerce is present. WooCommerce is not a required plugin.
4. `CoreBridgeV1::consume()` registers this plugin. On `plugins_loaded` priority -1000 the bridge loads either the active standalone WPLand Core or the highest embedded copy whose `metadata.php` version is inside `0.3.0`–`0.4.0`. It then registers `WPLand\Core\Foundation\Bootstrap\PluginBootstrap`, which boots the app on `init` priority 1.
5. `wpland_pt_loaded` fires on `init` priority 2. An incompatible or missing framework sets `wpland_core_framework_error` and the plugin shows an admin notice instead of booting.

Autoload (in `bootstrap/app.php`, not Composer at runtime):

- `WPLand\PluginTemplate\App\` → `app/`
- `WPLand\PluginTemplate\` → `src/`

Composer’s PSR-4 map mirrors that for PHPStan and PHPUnit only. The zip does not ship `vendor/`.

`features.hooks` is false. The only early hook file is required from the main file so WooCommerce compatibility is registered in time.

Record decisions in `docs/decisions/`.
