#!/usr/bin/env bash
#
# Builds the cPanel installation package:
#
#   dist/Veterinary-Management-v<version>-cPanel.zip
#
# Layout inside the ZIP (matches docs/08-deployment/CPANEL_INSTALLATION.md):
#   <package>/petyar_core/        application source (outside public_html)
#   <package>/public_html_files/  contents to upload into public_html/
#   <package>/guides/             installation / backup / cron guides
#
# Usage: scripts/build-cpanel-zip.sh [version]
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
VERSION="${1:-$(tr -d '[:space:]' < "$ROOT/VERSION")}"

if [[ -z "$VERSION" ]]; then
    echo "error: VERSION is empty" >&2
    exit 1
fi

NAME="Veterinary-Management-v${VERSION}-cPanel"
DIST="$ROOT/dist"
BUILD="$(mktemp -d)"
# The archive has NO wrapper folder: extracting it inside /home/USER/ creates
# /home/USER/petyar_core, /home/USER/public_html_files and /home/USER/guides,
# which is exactly what public/index.php and the install guide expect.
PKG="$BUILD"
CORE="$PKG/petyar_core"
PUBLIC="$PKG/public_html_files"
GUIDES="$PKG/guides"

cleanup() { rm -rf "$BUILD"; }
trap cleanup EXIT

mkdir -p "$CORE" "$PUBLIC" "$GUIDES" "$DIST"

echo "→ Building $NAME"

required=(app bootstrap config database resources routes storage cron bin VERSION .htaccess)
for item in "${required[@]}"; do
    if [[ ! -e "$ROOT/$item" ]]; then
        echo "error: required path missing: $item" >&2
        exit 1
    fi
    cp -R "$ROOT/$item" "$CORE/"
done

# Runtime folders must exist but stay empty (no dev data, no secrets).
mkdir -p "$CORE/storage/app" "$CORE/storage/cache" "$CORE/storage/logs" "$CORE/storage/backups" "$CORE/storage/documents"
for dir in app cache logs backups documents; do
    find "$CORE/storage/$dir" -mindepth 1 ! -name '.gitkeep' -exec rm -rf {} + 2>/dev/null || true
    touch "$CORE/storage/$dir/.gitkeep"
done
rm -f "$CORE/storage/app/installed.lock" "$CORE/storage/app/install.token"

# Front controller + self-hosted assets.
cp -R "$ROOT/public/." "$PUBLIC/"

# Operator guides (no internal planning docs).
cp "$ROOT/docs/08-deployment/CPANEL_INSTALLATION.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/SERVER_REQUIREMENTS.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/CRON_CONFIGURATION.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/BACKUP_RESTORE.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/UPDATE_GUIDE.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/TROUBLESHOOTING.md" "$GUIDES/" 2>/dev/null || true
cp "$ROOT/docs/08-deployment/WEB_INSTALLER.md" "$GUIDES/" 2>/dev/null || true

cat > "$GUIDES/README.txt" <<TXT
Petyar — Veterinary Clinic Management (cPanel package)
=====================================================

Version : $VERSION
Built   : $(date -u +"%Y-%m-%d %H:%M UTC")
Commit  : ${GITHUB_SHA:-$(git -C "$ROOT" rev-parse --short HEAD 2>/dev/null || echo unknown)}

Steps
-----
1. Upload this package to /home/USER/ in cPanel File Manager and extract it.
2. Move everything inside public_html_files/ into public_html/ (enable "Show Hidden Files"
   so that .htaccess is included).
3. Open https://YOUR-DOMAIN/install and follow the four steps. You need:
     - the install token from petyar_core/storage/app/install.token
     - MySQL database name/user/password created in cPanel
     - the clinic name and the first administrator account
4. After installation, delete the package ZIP, the leftover folders and the install token.
5. Create the daily cron job (see guides/CRON_CONFIGURATION.md):
     php -q /home/USER/petyar_core/cron/daily.php

Security notes
--------------
- Core source must stay outside public_html/.
- Never upload a real .env file: the web installer writes it for you.
- storage/ should be writable (0755) but not browsable.
TXT

# Sanity check: release package must not contain dev/test/secret material.
for forbidden in docs tests .git .env node_modules; do
    if find "$PKG" -name "$forbidden" -print -quit | grep -q .; then
        echo "error: forbidden path '$forbidden' found in package" >&2
        exit 1
    fi
done

ZIP="$DIST/$NAME.zip"
rm -f "$ZIP" "$ZIP.sha256"
( cd "$BUILD" && zip -r -q -9 "$ZIP" petyar_core public_html_files guides )

( cd "$DIST" && sha256sum "$(basename "$ZIP")" > "$(basename "$ZIP").sha256" )

BYTES="$(wc -c < "$ZIP" | tr -d ' ')"
echo "✓ $ZIP ($BYTES bytes)"
cat "$ZIP.sha256"
