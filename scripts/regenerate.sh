#!/usr/bin/env bash
# Regenerates src/ and docs/ from the public contract of the Timci API.
#
# Usage: scripts/regenerate.sh <path to timci-openapi-public.json>
#   The file comes from the backend repository (timciai-backend/timci-openapi-public.json).
#   Needs Java (the OpenAPI Generator runs on it) and Node (to run the generator CLI).
#
# src/ and docs/ are rewritten from scratch, so an operation that left the contract leaves the
# SDK too. The contract used is kept in openapi/ for traceability.
set -euo pipefail
cd "$(dirname "$0")/.."

SPEC="${1:-}"
if [ -z "$SPEC" ] || [ ! -f "$SPEC" ]; then
  echo "Usage: scripts/regenerate.sh <path to timci-openapi-public.json>" >&2
  exit 2
fi

VERSION="$(node -e 'console.log(JSON.parse(require("fs").readFileSync(process.argv[1], "utf8")).info.version)' "$SPEC")"
echo "Contract version: ${VERSION}"

[ -d node_modules ] || npm ci --no-audit --no-fund
[ "$(realpath "$SPEC")" = "$(realpath openapi/timci-openapi-public.json)" ] || cp "$SPEC" openapi/timci-openapi-public.json
rm -rf src docs
npx openapi-generator-cli generate \
  -i openapi/timci-openapi-public.json \
  -g php \
  -o . \
  -c openapi-generator-config.json \
  --skip-validate-spec

echo "Done. Contract ${VERSION}: SDK ${VERSION%.*}.x (the patch is the SDK's own). Review the diff, then tag."
