# Design system

WPLand admin UI is not drawn inside each plugin. It comes from two shared pieces, plus a thin JSON schema in the plugin.

| Piece | What it owns | Version |
| --- | --- | --- |
| **WPLand Core** (embedded in `lib/wpland-core`) | REST router, migrations, cron, autoload. PHP namespace `WPLand\Core` | `>= 0.3.0` and `< 0.4.0` |
| **shadcn/ui** (copied into `admin/src/kit`, MIT) | Buttons, fields, tabs, table, dialog, toast | source of the React components |
| **This plugin** | Schema, REST, tokens, Vite build in `assets/admin/` | its own header version |

Customers install one plugin. WPLand Core is not a separate download. The main file loads `lib/wpland-core/bridge.php` and calls `CoreBridgeV1::consume()`. On `plugins_loaded` at priority -1000 the bridge uses an active standalone WPLand Core plugin if one registered itself, otherwise it compares every embedded copy via `metadata.php` and loads the highest version once. `attach()` then refuses a copy outside the consumer's line (for `0.3.0`, that is `>= 0.3.0` and `< 0.4.0`). The loaded classes are `WPLand\Core\...`.

Replace the embedded tree with `./scripts/update-wpland-core.sh <directory-or-tgz>`. Do not hand-edit files under `lib/wpland-core/`. CI checks that `bridge.php` exists and that `metadata.php`'s version sits inside `WPLAND_PT_CORE_MIN` / `WPLAND_PT_CORE_BELOW`.

Do not copy compiled `style.css`, `admin.css`, or font files from another plugin into this repo. That freezes an old kit and copies the font into every zip. Build your own app instead.

## Tokens

Set on `#wpland-pt-admin` (the id uses the `wpland-pt-` prefix, so `scripts/init.sh` renames it with the plugin). Tailwind utilities are prefixed with that same id, and preflight is off, so the rules do not leak into the rest of wp-admin or into another plugin's root.

| Token | Value | Role |
| --- | --- | --- |
| `--wpland-color-brand` | `#f97316` | Accent, focus ring |
| `--wpland-color-brand-strong` | `#ea580c` | Primary buttons, white text (AA) |
| `--wpland-color-brand-hover` | `#c2410c` | Primary hover |
| `--wpland-color-brand-active` | `#9a3412` | Primary active |
| `--wpland-color-brand-soft` | `#fff7ed` | Soft orange background |
| `--wpland-color-canvas` | `#f5f7fb` | Page background |
| `--wpland-color-ink` | `#26323e` | Body text |
| `--wpland-color-danger` | `#b44555` | Errors, destructive actions |
| `--wpland-spacing` | `0.25rem` | Spacing unit |
| `--wpland-radius-md` | `0.375rem` | Inputs, chips |
| `--wpland-radius-lg` | `0.5rem` | Cards, buttons, dialogs |

Focus ring: `rgba(249, 115, 22, 0.35)`.

The shell `dir` is `rtl` or `ltr` from `is_rtl()`, full width, with 20px padding. There is no max-width. LTR uses a Latin system font. RTL sets the family to `WPLand Sans` (system fonts). `assets/admin-shell.css` (enqueued outside the React root) sets `#wpland-pt-wrap.wrap` margin, padding, and max-width to zero so wp-admin's `.wrap` gutter does not inset the page. Fields with schema `direction: ltr` (URLs, IBAN, mobile, card numbers) use the `htw-ltr` class. The font family is `WPLand Sans`.

Screens use underline tabs (`Tabs` `variant="underline"`, the default). Settings sections use a second underline tab list. `LoadProvider` draws the top progress bar; `useLoadTask` / `useNavigationProgress` drive it. `FormSkeleton`, `TableSkeleton`, and `ScreenSkeleton` hold the layout while data loads. `Button` `busy` shows `.wpland-spin` and disables the control.

### wp-admin reset

`admin/src/styles.css` keeps an **unlayered** block under `#wpland-pt-admin` for `button`, `input`, `select`, `textarea`, and links. Preflight is off, so without this block `forms.css`, `common.css`, and `buttons.css` paint gray beveled tabs, a misaligned switch, and a second chevron on `select`. The switch thumb uses logical `inset-inline-*` (not `translateX`). The select sits in `.wpland-select` at full width with one chevron. `npm run build` prefixes Tailwind utilities with the same id; selectors that already start with `#wpland-pt-admin` are left as they are, so the reset stays one id deep and unlayered.

### Previous brand

`#1767c1` was the brand before the legacy products pilot. It is not a current token.

| Old | New |
| --- | --- |
| `--el-color-brand-600` / `--wpland-color-brand` `#1767c1` | `--wpland-color-brand` `#f97316`, buttons `#ea580c` |
| `--el-color-canvas` `#f5f7fb` | `--wpland-color-canvas` |
| `--el-color-ink` `#26323e` | `--wpland-color-ink` |
| `--el-color-danger` `#b44555` | `--wpland-color-danger` |
| `--el-spacing` `.25rem` | `--wpland-spacing` |
| `--el-radius-md` `.375rem` | `--wpland-radius-md` |
| `--el-radius-lg` `.5rem` | `--wpland-radius-lg` |
| `.wpland-core-input--ltr` | `.wpland-ltr` / `dir="ltr"` |
| `wpland-core-vuejs` compiled `style.css` | `assets/admin/admin.css` from `admin/` |
| admin content `max-width: 1200px` | full width, 20px padding, `.wrap` neutralized |

## How a plugin builds its admin app

Source is `wpland-plugin-template/admin/` (Vite, React, Tailwind, copied shadcn/ui components). It is not shipped. `npm run build` writes `assets/admin/screen.js`, `admin.css`, and `manifest.json`. The script is named `screen.js` so `wp i18n make-json` does not treat it as a `.min.js` file. React, ReactDOM, and the JSX runtime are external and resolve to WordPress globals. The script depends on `wp-element`, `wp-api-fetch`, `wp-i18n`, and `react-jsx-runtime`.

There is no `wpland-core-vuejs` checkout and no `development/build-admin.mjs`.

```bash
cd wpland-plugin-template && npm ci && npm run build
```

CI rebuilds and fails if `assets/admin` does not match the source. The release workflow runs the same build before the zip, so the zip contains `assets/admin` and not `admin/` or `node_modules`.

`src/Admin/AdminPage.php` enqueues those files only when the hook is `toplevel_page_<slug>`. Nothing is enqueued on the front end.

## Bumping WPLand Core

The current line is WPLand Core 0.3 (`WPLand\Core`). Stay inside `>= 0.3.0` and `< 0.4.0` until every WPLand plugin moves together again.

1. Run `./scripts/update-wpland-core.sh` with the new WPLand Core tree. `metadata.php` must stay inside `WPLAND_PT_CORE_MIN` and `WPLAND_PT_CORE_BELOW`.
2. Smoke-test the settings schema (form render, save, `422`, forbidden without the capability). Confirm a site that still has standalone WPLand Core 0.3.x active boots the standalone copy, and a site without it boots `lib/wpland-core`.

A 0.4 upgrade is a breaking framework bump. Do it in a dedicated change. What an existing plugin must edit to adopt 0.3.0 is listed in [CONTRIBUTING.md](../CONTRIBUTING.md).

## Fonts

`assets/system-font/fonts.css` is enqueued with the handle `wpland-admin-font` and the family name `WPLand Sans`. Every WPLand plugin must use that same handle and family so WordPress prints the face once.

The files in the template are **system fonts** (SIL OFL). system fonts is a commercial family. Do not commit system fonts files unless WPLand has a license that covers redistribution. To opt in, add `assets/system-font/system fonts.woff2` and `system fontsBold.woff2` and point extra `@font-face` rules at `WPLand Sans` with `font-weight` 400 and 700. Until those files exist, system fonts is the face.

## What does not belong in the shared starter

Payment routing, bank drivers, relay/envelope code, and Mana checkout are product-specific. The old compiled Vue kit is not part of this template.
