#!/bin/sh
set -eu

find app -name '*.json' -print0 | xargs -0 -n1 python3 -m json.tool >/dev/null
find app -name '*.php' -print0 | xargs -0 -n1 php -l >/dev/null

echo "Validation passed."
