#!/usr/bin/env bash
set -euo pipefail

echo "Pulling latest changes from origin/main..."
git pull --ff-only origin main

echo "Running pending database migrations..."
php database/migrate.php up

echo "Deployment and migrations completed successfully."
