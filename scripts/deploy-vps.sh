#!/bin/bash
# VPS Deploy Script (V1)
# Place this in your project root on the VPS

echo "--- 0. Configuring Git for VPS ---"
git config --global --add safe.directory /var/www/euginebill

echo "--- 1. Pulling changes from GitHub ---"
git pull origin main

echo "--- 2. Building dependency inside Docker ---"
# Add safe directory config INSIDE the container to prevent dubious ownership errors
docker compose exec app git config --global --add safe.directory /var/www

# Run composer as root if user permissions are failing, then fix ownership
docker compose exec app composer install --optimize-autoloader --no-interaction

echo "--- 3. Optimizing Laravel inside Docker ---"
# Force clear absolute paths before optimizing
docker compose exec app php artisan config:clear
docker compose exec app php artisan view:clear
docker compose exec app php artisan optimize

echo "--- 4. Syncing changes back to GitHub ---"
# Commit all generated changes (like lockfiles or build artifacts)
git add .
git commit -m "VPS Sync: $(date +'%Y-%m-%d %H:%M:%S')"
git push origin main

echo "Done! 🎉"
