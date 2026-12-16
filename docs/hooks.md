# Hooks reference

All hooks use the `wpland_pt_` prefix. Keep this list in sync with `wpland-plugin-template/AI-GUIDE.md` and the code. `scripts/check-catalog.php` fails if the guide mentions a `wpland_pt_*` name the PHP does not contain.

| Hook | Type | Arguments | Purpose |
| --- | --- | --- | --- |
| `wpland_pt_activated` | action | — | Fires on activation, after the PHP / WordPress version gate. |
| `wpland_pt_deactivated` | action | — | Fires on deactivation. |
| `wpland_pt_loaded` | action | — | Fires on `init` priority 2, after WPLand Core boots the plugin. |
| `wpland_pt_settings_schema` | filter | `array $schema` | Settings form schema before the REST response. |
| `wpland_pt_settings` | filter | `array $settings` | Sanitized settings before they are saved. |
| `wpland_pt_sample_cron` | action | — | Fired by `crons/sample.php`. Delete that file if the product has no use for it. |

## REST

Namespace `wpland-pt/v1` (the slug plus `/v1`).

- `GET /wp-json/wpland-pt/v1/admin/settings/schema` — form schema. Capability `WPLAND_PT_CAPABILITY` and a `wp_rest` nonce.
- `POST /wp-json/wpland-pt/v1/admin/settings` — save. Same capability and nonce. Validation errors are HTTP 422.

## Options

- `wpland_pt_settings` — sample form (`enabled`, `notice`, `site_url`, `delete_data_on_uninstall`).
- `wpland_pt_texts` — overrides for customer-facing `Text` cases.

## Removed in 0.3.0

`wpland_pt_modules`, `wpland_pt_before_boot`, and the `[wpland_pt_hello]` shortcode belonged to the previous PSR-4 sample. They are not registered.
