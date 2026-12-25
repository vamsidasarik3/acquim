#!/usr/bin/env bash
set -euo pipefail

MSG="${1:-Changes}"

echo "Staging changes..."
git add .

echo "Committing changes..."
if git diff --cached --quiet; then
  echo "Nothing new to commit."
else
  git commit -m "$MSG"
fi

echo "Pushing to origin main..."
git push origin main
echo "Done."
