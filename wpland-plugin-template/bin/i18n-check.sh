#!/usr/bin/env bash
# Fail when languages/wpland-plugin-template.pot is stale.
set -euo pipefail

cd "$(dirname "$0")/.."

if ! command -v wp >/dev/null 2>&1; then
  echo "wp (WP-CLI) is required. Install https://wp-cli.org/ and retry." >&2
  exit 1
fi

DOMAIN=wpland-plugin-template
POT="languages/${DOMAIN}.pot"
TMP="$(mktemp)"
trap 'rm -f "$TMP"' EXIT

wp i18n make-pot . "$TMP" \
  --domain="$DOMAIN" \
  --exclude=node_modules,vendor,lib,tests,admin/src,admin/harness,bin \
  --skip-audit \
  --headers='{"Report-Msgid-Bugs-To":"https://wpland.org","Language-Team":"WPLand <https://wpland.org>","Copyright":"WPLand"}' \
  >/dev/null

# Compare msgid sets loosely: strip volatile header dates.
normalize() {
  sed -E '/^"POT-Creation-Date:/d;/^"PO-Revision-Date:/d;/^"X-Generator:/d' "$1"
}

if ! diff -u <(normalize "$POT") <(normalize "$TMP") >/dev/null; then
  echo "languages/${DOMAIN}.pot is stale. Run npm run i18n." >&2
  diff -u <(normalize "$POT") <(normalize "$TMP") || true
  exit 1
fi

echo "i18n-check: OK"
