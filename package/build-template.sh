#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

VERSION="1.0.1"
OUT_DIR="$SCRIPT_DIR/dist"
OUT_FILE="$OUT_DIR/tpl_newsilk-${VERSION}.zip"

mkdir -p "$OUT_DIR"
rm -f "$OUT_FILE"

# IMPORTANT: zip must contain top-level folder tpl_newsilk/
zip -r "$OUT_FILE" tpl_newsilk >/dev/null

echo "Built: $OUT_FILE"
unzip -l "$OUT_FILE" | sed -n '1,20p'
