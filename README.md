# WPLand Plugin Template

Starter repository for [WPLand](https://wpland.org) WordPress plugins.

Each product is **one** install: WPLand Core is embedded in `lib/wpland-core` under the PHP namespace `WPLand\Core`. A site that already runs a compatible standalone WPLand Core plugin may use that copy instead. The admin UI is a React app in `admin/` built with **shadcn/ui** (MIT) and Tailwind into `assets/admin` (WordPress React via `wp-element`).

## Layout

```
.
├── wpland-plugin-template/     # shippable plugin folder
│   ├── wpland-plugin-template.php
│   ├── lib/wpland-core/        # embedded WPLand Core
│   ├── admin/                  # React source (not shipped)
│   ├── assets/admin/           # built admin assets (shipped)
│   └── AI-GUIDE.md
├── scripts/
│   ├── new-plugin.sh           # scaffold a product from this template
│   ├── update-wpland-core.sh
│   └── check-catalog.php
└── product.json
```

## Quick start

```bash
git clone <this-repo>
./scripts/new-plugin.sh <slug> "<Plugin Name>" <Namespace> <abbr> [--store-slug <store-slug>]
cd wpland-<slug>
composer install
npm ci && npm run build && npm run i18n
php ../scripts/check-catalog.php
```

Placeholders for a **new** plugin after `new-plugin.sh`: folder `wpland-<slug>`, namespace `WPLand\<Product>`, prefix `wpland_<abbr>_` / `WPLAND_<ABBR>_`, REST `wpland-<abbr>/v1`.

## WPLand Core

Refresh the embed with `./scripts/update-wpland-core.sh /path/to/wpland-core`, then confirm `WPLAND_PT_CORE_MIN` / `WPLAND_PT_CORE_BELOW` still accept the embedded version and run `php scripts/check-catalog.php`.

## Versions and catalog

- Plugin header `Version`, `WPLAND_PT_VERSION`, `readme.txt` Stable tag, `package.json`, and `AI-GUIDE.md` line 1 `Plugin-Version:` must match.
- `product.json` has **no** `version` key.
- Releases are Git tags `vX.Y.Z`. wpland.org syncs the latest GitHub Release.

## Support

Email support@wpland.org.

## Licence

GPL-2.0-or-later.
