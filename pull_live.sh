#!/usr/bin/env bash
set -euo pipefail

echo "Pulling latest changes from origin/main..."
git pull --ff-only origin main
echo "Done."
