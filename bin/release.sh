#!/usr/bin/env bash
# Sestaví instalovatelný ZIP pluginu do dist/ (build bloků + jen produkční závislosti).
set -euo pipefail
cd "$(dirname "$0")/.."
version=$(sed -n 's/^ \* Version: *//p' vvoleman-core.php | tr -d '\r ')
npm ci --no-audit --no-fund && npm run build
stage=$(mktemp -d)
mkdir "$stage/vvoleman-core"
rsync -a --exclude-from=.distignore ./ "$stage/vvoleman-core/"
cp composer.json "$stage/vvoleman-core/"
[ -f composer.lock ] && cp composer.lock "$stage/vvoleman-core/"
(cd "$stage/vvoleman-core" && composer install --no-dev --classmap-authoritative --no-interaction --quiet && rm -f composer.json composer.lock)
mkdir -p dist
(cd "$stage" && zip -qr "vvoleman-core-$version.zip" vvoleman-core)
mv "$stage/vvoleman-core-$version.zip" dist/
echo "dist/vvoleman-core-$version.zip"
