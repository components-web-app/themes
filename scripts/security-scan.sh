#!/bin/sh
# Scans the themes and components with Semgrep's PHP, secrets and GitHub Actions rules, plus .semgrep/. Needs Docker, or semgrep itself.
# Exits 1 on a finding, 2 when the scan couldn't run. Not a problem? Put "nosemgrep: <rule>" and the reason on its line.
set -u
cd "$(dirname "$0")/.." || exit 2

# The same version and digest as the template's and the module's scans, so a copied component passes theirs too.
IMAGE=semgrep/semgrep:1.189.0@sha256:2408c330d17e5454690bb878ecbe48161ca20dca131c763128f0dc4b01e27d40

if ! command -v semgrep >/dev/null 2>&1; then
  docker run --rm --init -v "$PWD:/src:ro" -w /src "$IMAGE" sh scripts/security-scan.sh "$@"
  code=$?
  [ "$code" = 1 ] || [ "$code" = 0 ] || code=2
  exit "$code"
fi

report=$(mktemp -d)
# The checkout can belong to another user than the container's.
export GIT_CONFIG_COUNT=1 GIT_CONFIG_KEY_0=safe.directory GIT_CONFIG_VALUE_0="$PWD"
# With no answer from semgrep.dev, Semgrep retries for minutes. macOS has no timeout command.
limit=
command -v timeout >/dev/null 2>&1 && limit="timeout -k 10 300"
$limit semgrep scan --metrics=off --disable-version-check --quiet --severity ERROR \
  --config p/php --config p/secrets --config p/github-actions --config .semgrep "$@" \
  --json --output "$report/semgrep.json" . || { echo "Semgrep couldn't run (are its rules on semgrep.dev reachable?)"; exit 2; }

# Never prints the matched code: for a secret, that would put it in the public job log.
python3 - "$report/semgrep.json" <<'PY'
import json, sys
report = json.load(open(sys.argv[1]))
scanned = report['paths']['scanned']
for error in report['errors']:
    if error.get('level') == 'error':
        print('Semgrep error:', error.get('type'))
# A missing rule set or a wrong folder otherwise passes as "0 findings".
unread = [kind for kind in ('.php', '.ts', '.vue') if not any(path.endswith(kind) for path in scanned)]
if unread:
    print(f"Semgrep read no {' or '.join(unread)} files ({len(scanned)} files in all), so this scan proves nothing.")
    sys.exit(2)
for finding in report['results']:
    rule = finding['check_id'].split('.')[-1]
    print(f"{finding['path']}:{finding['start']['line']}  {rule}")
    print('    ' + (finding['extra']['message'] if rule.startswith('cwa-') else finding['extra'].get('metadata', {}).get('source', '')))
print(f"{len(report['results'])} serious findings in {len(scanned)} files.")
sys.exit(1 if report['results'] else 0)
PY
