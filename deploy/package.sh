#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/deploy/output"
ARCHIVE="$ROOT/deploy/namecheap-upload.zip"

echo "→ Cleaning previous output..."
rm -rf "$OUT"
mkdir -p "$OUT/portfolio" "$OUT/public_html"

echo "→ Copying Laravel app into portfolio/..."
rsync -a \
  --exclude='node_modules' \
  --exclude='.git' \
  --exclude='tests' \
  --exclude='public' \
  --exclude='deploy' \
  --exclude='.env' \
  --exclude='.env.*' \
  --exclude='storage/logs/*.log' \
  "$ROOT/" "$OUT/portfolio/"

echo "→ Copying public assets into public_html/..."
rsync -a "$ROOT/public/" "$OUT/public_html/"
cp "$ROOT/deploy/public_html/index.php" "$OUT/public_html/index.php"

echo "→ Adding production .env..."
cp "$ROOT/deploy/env.production.txt" "$OUT/portfolio/.env"

echo "→ Ensuring storage directories exist..."
mkdir -p "$OUT/portfolio/storage/framework/"{cache/data,sessions,views}
mkdir -p "$OUT/portfolio/storage/logs"
touch "$OUT/portfolio/storage/logs/.gitkeep"

echo "→ Linking Vite build assets for split public_html layout..."
mkdir -p "$OUT/portfolio/public"
ln -sfn ../../public_html/build "$OUT/portfolio/public/build"

echo "→ Creating zip archive..."
rm -f "$ARCHIVE"
(cd "$OUT" && zip -rq "$ARCHIVE" portfolio public_html)

echo ""
echo "Done."
echo "  Folder: $OUT"
echo "  Zip:    $ARCHIVE"
du -sh "$OUT" "$ARCHIVE"
