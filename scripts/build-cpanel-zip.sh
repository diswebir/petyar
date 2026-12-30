#!/usr/bin/env bash
# Thin wrapper: the canonical builder is scripts/build-cpanel-zip.php (runs anywhere PHP exists).
set -euo pipefail
cd "$(dirname "$0")/.."
php scripts/build-cpanel-zip.php "$@"
