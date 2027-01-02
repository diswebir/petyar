#!/usr/bin/env bash
# Build the cPanel-ready Petyar release zip:
#   dist/Veterinary-Management-v{VERSION}-cPanel.zip
#
# Layout inside the zip:
#   petyar_core/   core code (outside the web root on the server)
#   public_html/   document root contents (index.php, assets, fonts, branding)
#   README-INSTALL.txt
#
# Excluded: docs/, tests/, .git/, tmp-wasm/, .env, installed.lock,
# install.token, installer state, sqlite databases, backups, logs, dist/.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
VERSION="$(tr -d ' \r\n' < "$ROOT/VERSION")"
VERSION="${VERSION#v}"
NAME="Veterinary-Management-v${VERSION}-cPanel"
OUT_DIR="$ROOT/dist"
OUT_ZIP="$OUT_DIR/${NAME}.zip"

STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT
CORE="$STAGE/petyar_core"
WEB="$STAGE/public_html"
mkdir -p "$CORE" "$WEB" "$OUT_DIR"

echo "==> Building $NAME (version $VERSION)"

# --- Core files ---
for item in app config database resources routes scripts storage composer.json VERSION .env.example THIRD-PARTY-LICENSES; do
  if [ -e "$ROOT/$item" ]; then
    cp -a "$ROOT/$item" "$CORE/$item"
  fi
done
# Safety deny-access files travel with the core.
cp -a "$ROOT/.htaccess" "$CORE/.htaccess" 2>/dev/null || true

# --- Web root contents ---
cp -a "$ROOT/public/." "$WEB/"

# --- Purge runtime state from the stage ---
rm -f "$CORE/.env" \
      "$CORE/storage/app/installed.lock" \
      "$CORE/storage/app/install.token" \
      "$CORE/storage/app/database.sqlite" \
      "$CORE/storage/app/database.sqlite-wal" \
      "$CORE/storage/app/database.sqlite-shm" \
      "$CORE/storage/app/test-e2e.sqlite" 2>/dev/null || true
rm -rf "$CORE/storage/app/installer"
find "$CORE/storage/app/backups" "$CORE/storage/app/private" "$CORE/storage/logs" -type f ! -name '.gitkeep' -delete 2>/dev/null || true
# Empty framework view cache.
find "$CORE/storage/framework" -name '*.php' -delete 2>/dev/null || true

# --- Install instructions shipped inside the zip ---
cat > "$STAGE/README-INSTALL.txt" <<'TXT'
Petyar — راهنمای نصب روی cPanel (بدون SSH)
==========================================

ساختار بسته:
  petyar_core/   کد اصلی سامانه — باید خارج از public_html باشد
  public_html/   محتوای ریشه وب

گام‌های نصب:
1) در cPanel از MySQL® Databases یک دیتابیس + کاربر دیتابیس بسازید (دسترسی ALL PRIVILEGES).
2) در File Manager، پوشه petyar_core را در مسیر خانگی (/home/USER/) آپلود و استخراج کنید.
3) محتوای public_html را داخل public_html هاست خود جایگزین کنید.
   توجه: اگر دامنه روی ساب‌فولدر تنظیم شده، public/index.php باید در همان ریشه وب باشد.
4) مجوز پوشه‌های زیر در petyar_core را 775 (قابل نوشتن) کنید:
     storage/app, storage/app/backups, storage/app/private,
     storage/framework/views, storage/logs
5) فایل petyar_core/storage/app/install.token از قبل وجود دارد؛ مقدارش را باز کنید.
6) مرورگر را به نشانی https://YOUR-DOMAIN/install ببرید و توکن را وارد کنید؛
   مراحل نصب‌کننده را کامل کنید (دیتابیس MySQL پیشنهادی است).
7) در cPanel ← Cron Jobs هر ۵ دقیقه این دستور را اضافه کنید:
     /usr/local/bin/ea-php83 /home/USER/petyar_core/scripts/cron.php
   (مسیر PHP ممکن است ea-php82 یا php باشد — از بخش Select PHP Version بررسی کنید.)
8) با موبایل مدیر وارد شوید: https://YOUR-DOMAIN/login

نیازمندی‌ها: PHP >= 8.2 با افزونه‌های pdo_mysql, mbstring, openssl, zip, gd, fileinfo
TXT

# --- Zip it ---
rm -f "$OUT_ZIP"
if command -v zip >/dev/null 2>&1; then
  (cd "$STAGE" && zip -qr "$OUT_ZIP" petyar_core public_html README-INSTALL.txt)
else
  python3 - "$STAGE" "$OUT_ZIP" <<'PY'
import os, sys, zipfile
stage, out = sys.argv[1], sys.argv[2]
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for base, _dirs, files in os.walk(stage):
        for f in files:
            full = os.path.join(base, f)
            z.write(full, os.path.relpath(full, stage))
PY
fi

# --- Report ---
if command -v sha256sum >/dev/null 2>&1; then
  sha256sum "$OUT_ZIP" | tee "$OUT_ZIP.sha256"
else
  shasum -a 256 "$OUT_ZIP" | tee "$OUT_ZIP.sha256"
fi
echo "==> Created $OUT_ZIP"
ls -lh "$OUT_ZIP"
