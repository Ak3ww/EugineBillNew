#!/bin/bash
# VPS Deploy Script (V1)
# Place this in your project root on the VPS

echo "--- 1. Pulling changes from GitHub ---"
git pull origin main

echo "--- 2. Building dependency inside Docker ---"
# Composer install inside Docker
docker compose exec -u euginebill app composer install --optimize-autoloader

# NPM build inside Docker (if applicable)
if [ -f "package.json" ]; then
    docker compose exec -u euginebill app npm install
    docker compose exec -u euginebill app npm run build
fi

echo "--- 3. Optimizing Laravel inside Docker ---"
# Clear and optimize cache inside Docker
docker compose exec -u euginebill app php artisan optimize

echo "--- 4. Syncing changes back to GitHub ---"
# Commit all generated changes (like lockfiles or build artifacts)
git add .
git commit -m "VPS Sync: $(date +'%Y-%m-%d %H:%M:%S')"
git push origin main

echo "Done! 🎉"
