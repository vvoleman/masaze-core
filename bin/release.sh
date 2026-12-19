#!/usr/bin/env bash
# Sestaví instalovatelný ZIP pluginu do dist/ (build bloků + jen produkční závislosti).
set -euo pipefail
cd "$(dirname "$0")/.."
version=$(sed -n 's/^ \* Version: *//p' annalou-core.php | tr -d '\r ')
npm ci --no-audit --no-fund && npm run build
stage=$(mktemp -d)
mkdir "$stage/annalou-core"
rsync -a --exclude-from=.distignore ./ "$stage/annalou-core/"
cp composer.json "$stage/annalou-core/"
[ -f composer.lock ] && cp composer.lock "$stage/annalou-core/"
(cd "$stage/annalou-core" && composer install --no-dev --classmap-authoritative --no-interaction --quiet && rm -f composer.json composer.lock)
mkdir -p dist
(cd "$stage" && zip -qr "annalou-core-$version.zip" annalou-core)
mv "$stage/annalou-core-$version.zip" dist/
echo "dist/annalou-core-$version.zip"
