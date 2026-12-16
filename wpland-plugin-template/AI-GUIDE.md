Plugin-Version: 1.0.0

# AI-GUIDE — WPLand Plugin Template

## Who this is for

Customers and vibe coders extending **WPLand Plugin Template** with an AI coding agent. Read this file first, then inspect the source in the plugin folder. Do not invent hooks, REST routes, or admin pages that are not listed here or present in the code.

After `scripts/new-plugin.sh` the folder, namespace, and prefixes below are renamed. Use the names you see in *this* copy of the plugin.

## Identity

- Folder / text domain / menu slug: `wpland-plugin-template`
- PHP namespace: `WPLand\PluginTemplate` (app: `WPLand\PluginTemplate\App`)
- Prefix: `wpland_pt_` / `WPLAND_PT_*`
- REST namespace: `wpland-pt/v1` (`WPLAND_PT_REST_NAMESPACE`)
- Admin root: `#wpland-pt-admin`, wrap `#wpland-pt-wrap`, JS global `window.wplandPtAdmin`

## Architecture and key files

Admin screens are JSON schemas rendered by a React app (shadcn/ui components with Tailwind) built into `assets/admin`. React comes from WordPress (`wp-element`), not from this plugin. WPLand Core ships in `lib/wpland-core` (customers do not install a second plugin). Its PHP namespace is `WPLand\Core`. If the site already has a compatible standalone WPLand Core plugin active, that copy may be used instead. The screen direction follows the site locale (`is_rtl()`). Use the system font stack.

- `wpland-plugin-template.php` — headers, constants (`WPLAND_PT_FILE`, `WPLAND_PT_VERSION`, `WPLAND_PT_SLUG`, `WPLAND_PT_CAPABILITY`, `WPLAND_PT_REST_NAMESPACE`, `WPLAND_PT_CORE_MIN` / `BELOW`), then `CoreBridgeV1::consume()` for the embedded core. The main filename is always `WPLAND_PT_FILE` (`__FILE__`). Do not hardcode it. Do not add `Requires Plugins` for the core.
- `lib/wpland-core/` — embedded WPLand Core. Do not edit it. Refresh with `scripts/update-wpland-core.sh`.
- `bootstrap/app.php` — app name, autoload, REST namespace via `WPLAND_PT_REST_NAMESPACE`.
- `hooks/early/woocommerce.php` — declares WooCommerce HPOS and checkout-blocks compatibility with `WPLAND_PT_FILE`.
- `pages/admin.php` — one settings screen. Capability is `WPLAND_PT_CAPABILITY`.
- `routes/api.php` — REST map. Settings routes use the same `WPLAND_PT_CAPABILITY`.

## Stored data

- Option `wpland_pt_settings` — settings from the schema screen.
- Option `wpland_pt_texts` — optional customer text overrides.
- Table `{wp_prefix}wpland_pt_notes` — sample notes table from the starter migration.

## Hooks

- `wpland_pt_activated` — activation.
- `wpland_pt_deactivated` — deactivation.
- `wpland_pt_loaded` — after the plugin has loaded.
- `wpland_pt_settings` — settings filter.
- `wpland_pt_settings_schema` — settings schema filter.
- `wpland_pt_sample_cron` — sample cron hook.

## REST routes

Base: `wpland-pt/v1`. See `routes/api.php` for the map. Capability: `WPLAND_PT_CAPABILITY`.

## Extending safely

Build a companion plugin. Never edit `lib/wpland-core`. Use the hooks and REST routes listed above.

## Example prompts for AI assistants

- Add a setting field to the schema and persist it through the existing settings REST route.
- Schedule a weekly cron that reuses `wpland_pt_sample_cron` patterns.

## Support

Email support@wpland.org.
