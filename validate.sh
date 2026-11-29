#!/bin/sh
set -eu

find app -name '*.json' -exec sh -c 'for f do python3 -m json.tool "$f" >/dev/null || exit 1; done' sh {} +
find app -name '*.php' -exec sh -c 'for f do php -l "$f" >/dev/null || exit 1; done' sh {} +

echo "Validation passed."
