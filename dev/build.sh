#!/usr/bin/env bash
# Rebuild theme patterns/templates/parts and the starter-content pages.
# Needs a running WordPress with the Cornerstone theme active (for the block
# parser) — pass its URL and an admin login:
#   dev/build.sh http://localhost:8080 admin password
set -euo pipefail
cd "$(dirname "$0")"
URL=${1:?wordpress url}; USER=${2:?admin user}; PASS=${3:?admin password}
python3 build_templates.py
node canon.js "$URL" "$USER" "$PASS" src build
python3 make_starter.py
node canon.js "$URL" "$USER" "$PASS" src build
python3 build.py
