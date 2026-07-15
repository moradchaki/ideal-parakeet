#!/bin/bash
# Server Setup Script for LUMINA ELITE
# Run this ONCE on your fresh VPS

set -e

echo "=== LUMINA ELITE Server Setup ==="

# Update system
echo ">>> Updating system..."
sudo apt-get update -y
sudo apt-get upgrade -y

# Install Docker
echo ">>> Installing Docker..."
if ! command -v docker &> /dev/null; then
    curl -fsSL https://get.docker.com -o get-docker.sh
    sudo sh get-docker.sh
    rm get-docker.sh
    sudo usermod -aG docker $USER
fi

# Install Docker Compose
echo ">>> Installing Docker Compose..."
if ! command -v docker compose &> /dev/null; then
    sudo apt-get install -y docker-compose-plugin
fi

# Install Git
echo ">>> Installing Git..."
sudo apt-get install -y git

# Create project directory
echo ">>> Setting up project directory..."
sudo mkdir -p /var/www/laptops
sudo chown $USER:$USER /var/www/laptops

# Clone repository
echo ">>> Cloning repository..."
cd /var/www/laptops
git clone https://github.com/moradchaki/repo1.git .

# Create production env file
echo ">>> Creating production environment file..."
if [ ! -f .env.local ]; then
    cp .env.production .env.local
    echo ""
    echo "=========================================="
    echo "IMPORTANT: Edit .env.local with your settings!"
    echo "  - Change APP_SECRET to a random string"
    echo "  - Change DB_ROOT_PASSWORD to a secure password"
    echo "  - Update DATABASE_URL with the new password"
    echo "=========================================="
    echo ""
fi

# Create log directories
mkdir -p var/log/nginx
mkdir -p var/log

echo ""
echo "=== Setup Complete! ==="
echo ""
echo "Next steps:"
echo "1. Edit /var/www/laptops/.env.local with your settings"
echo "2. Set up GitHub repository secrets:"
echo "   - SERVER_HOST: Your server IP"
echo "   - SERVER_USER: Your SSH username"
echo "   - SERVER_SSH_KEY: Your private SSH key"
echo "   - SERVER_PORT: 22 (or your SSH port)"
echo "3. Push to main branch to trigger deployment"
echo ""
echo "For manual deployment, run:"
echo "  cd /var/www/laptops && bash deploy.sh"
