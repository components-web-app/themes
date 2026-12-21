#!/bin/sh
# Runs the components' API tests in a project whose stack is running. Only the components the project has are tested.
# Usage: tests/run.sh <project folder>
set -eu

TESTS=$(cd "$(dirname "$0")" && pwd)
PROJECT=$(cd "${1:?usage: tests/run.sh <project folder>}" && pwd)
[ -f "$PROJECT/cwa.lock.json" ] || { echo "$PROJECT has no cwa.lock.json: add a theme or component to it first." >&2; exit 1; }

# Copied into a folder of their own, so the project's tests are never touched.
COPY="$PROJECT/api/tests/ThemesRepository"
[ ! -e "$COPY" ] || { echo "$COPY already exists. Delete it if an earlier run left it behind." >&2; exit 1; }
trap 'rm -rf "${COPY:?}"' EXIT
trap 'exit 1' HUP INT TERM
mkdir -p "$COPY"

for folder in "$TESTS"/*/; do
  name=$(basename "$folder")
  if node -e 'const [file, name] = process.argv.slice(1); process.exit(name in (JSON.parse(require("fs").readFileSync(file, "utf8")).components ?? {}) ? 0 : 1)' "$PROJECT/cwa.lock.json" "$name"; then
    cp -R "$folder" "$COPY/$name"
    echo "Testing $name"
  else
    echo "Skipping $name: the project doesn't have it"
  fi
done
[ -n "$(ls "$COPY")" ] || { echo "The project has none of the components with tests." >&2; exit 1; }

# The functional tests drop the schema, so they get a database of their own.
cd "$PROJECT"
docker compose exec -T php sh -c '
  export APP_ENV=test DATABASE_URL="$(echo "$DATABASE_URL" | sed -E "s#/[^/?]+(\?|\$)#/themes_test\1#")"
  bin/console doctrine:database:create --if-not-exists --quiet
  vendor/bin/phpunit tests/ThemesRepository
'
