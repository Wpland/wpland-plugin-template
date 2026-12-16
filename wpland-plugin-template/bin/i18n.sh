#!/usr/bin/env bash
# Rebuild the gettext catalog from PHP (and the Vite bundle when present).
# English source only — no translation files are shipped with this template.
set -euo pipefail

cd "$(dirname "$0")/.."

if ! command -v wp >/dev/null 2>&1; then
  echo "wp (WP-CLI) is required. Install https://wp-cli.org/ and retry." >&2
  exit 1
fi

DOMAIN=wpland-plugin-template
POT="languages/${DOMAIN}.pot"

wp i18n make-pot . "$POT" \
  --domain="$DOMAIN" \
  --exclude=node_modules,vendor,lib,tests,admin/src,admin/harness,bin \
  --skip-audit \
  --headers='{"Report-Msgid-Bugs-To":"https://wpland.org","Language-Team":"WPLand <https://wpland.org>","Copyright":"WPLand"}'

# Drop any leftover translation binaries if present.
find languages -maxdepth 1 \( -name '*.po' -o -name '*.mo' -o -name '*.json' \) ! -name '*.pot' -delete 2>/dev/null || true

echo "Wrote $POT"
