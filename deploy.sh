#!/bin/bash
# Manual Deploy Script for LUMINA ELITE
# Run this on the server to deploy manually

set -e

echo "=== LUMINA ELITE Deployment ==="
echo "Started at $(date)"

cd /var/www/laptops

# Pull latest code
echo ">>> Pulling latest code..."
git pull origin main

# Build containers
echo ">>> Building containers..."
docker compose -f compose.yaml -f compose.prod.yaml build --no-cache

# Stop containers gracefully
echo ">>> Stopping containers..."
docker compose -f compose.yaml -f compose.prod.yaml down

# Start containers
echo ">>> Starting containers..."
docker compose -f compose.yaml -f compose.prod.yaml up -d

# Wait for database
echo ">>> Waiting for database..."
sleep 10

# Install/update dependencies
echo ">>> Installing dependencies..."
docker compose -f compose.yaml -f compose.prod.yaml exec -T php composer install --no-dev --optimize-autoloader --no-interaction

# Run migrations
echo ">>> Running migrations..."
docker compose -f compose.yaml -f compose.prod.yaml exec -T php php bin/console doctrine:migrations:migrate --no-interaction

# Clear and warm up cache
echo ">>> Warming up cache..."
docker compose -f compose.yaml -f compose.prod.yaml exec -T php php bin/console cache:clear --env=prod
docker compose -f compose.yaml -f compose.prod.yaml exec -T php php bin/console asset-map:compile

# Reload PHP-FPM
echo ">>> Reloading PHP-FPM..."
docker compose -f compose.yaml -f compose.prod.yaml restart php

echo ""
echo "=== Deployment Complete! ==="
echo "Completed at $(date)"
echo "Your app should be live at http://$(hostname -I | awk '{print $1}'):80"
