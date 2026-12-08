#!/bin/bash
# Synchronisiert Parser + Darstellung und baut dist/e-rechnung-anzeigen-<version>.zip
set -euo pipefail
cd "$(dirname "$0")"
cp ../xrechnung-reader/src/xrechnung-reader.js assets/
cp ../e-rechnung-viewer-extension/viewer.js assets/
V=$(grep -m1 "Stable tag:" readme.txt | awk '{print $3}')
grep -q "Version:           $V" e-rechnung-anzeigen.php || { echo "Version in PHP != readme ($V)"; exit 1; }
rm -rf dist && mkdir -p dist/e-rechnung-anzeigen
cp -r e-rechnung-anzeigen.php readme.txt assets dist/e-rechnung-anzeigen/
(cd dist && python -c "import shutil; shutil.make_archive('e-rechnung-anzeigen-$V', 'zip', '.', 'e-rechnung-anzeigen')")
echo "dist/e-rechnung-anzeigen-$V.zip"
