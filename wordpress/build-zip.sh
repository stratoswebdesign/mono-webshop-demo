#!/usr/bin/env bash
# A téma telepíthető ZIP-je: npm-build, majd mono-theme.zip a wordpress/dist mappába.
set -euo pipefail
cd "$(dirname "$0")"
(cd .. && npm ci --silent)
(cd islands && npm ci --silent && npm run build)
mkdir -p dist
rm -f dist/mono-theme.zip
(cd . && zip -qr dist/mono-theme.zip mono-theme -x '*.DS_Store')
echo "Kész: wordpress/dist/mono-theme.zip ($(du -h dist/mono-theme.zip | cut -f1))"
