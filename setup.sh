#!/bin/bash

# OpenFileVault Setup Script
# This script sets up the project for local development

echo "========================================="
echo "  OpenFileVault Setup"
echo "========================================="
echo ""

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP is not installed."
    echo ""
    echo "Install PHP:"
    echo "  Ubuntu/Debian: sudo apt install php php-sqlite3 php-fpm"
    echo "  macOS:         brew install php"
    echo "  Windows:       Download from https://windows.php.net/"
    echo ""
    exit 1
fi

# Check PHP version
PHP_VERSION=$(php -r 'echo PHP_VERSION;')
PHP_MAJOR=$(echo "$PHP_VERSION" | cut -d. -f1)
PHP_MINOR=$(echo "$PHP_VERSION" | cut -d. -f2)

if [ "$PHP_MAJOR" -lt 8 ]; then
    echo "ERROR: PHP 8.0 or higher required. Found: $PHP_VERSION"
    exit 1
fi

echo "PHP version: $PHP_VERSION"

# Check for SQLite extension
if ! php -m | grep -qi sqlite; then
    echo "ERROR: SQLite extension not found."
    echo ""
    echo "Install SQLite extension:"
    echo "  Ubuntu/Debian: sudo apt install php-sqlite3"
    echo "  macOS:         brew install php (includes sqlite)"
    echo ""
    exit 1
fi

echo "SQLite extension: OK"

# Check for required PHP functions
for func in "json_encode" "password_hash" "session_start" "filter_var" "bin2hex" "random_bytes"; do
    if ! php -r "if(!function_exists('$func')) exit(1);" 2>/dev/null; then
        echo "ERROR: PHP function $func not available."
        exit 1
    fi
done

echo "PHP functions: OK"

# Create required directories
echo ""
echo "Creating directories..."

mkdir -p storage/database
mkdir -p storage/logs
mkdir -p uploads

echo "  storage/database"
echo "  storage/logs"
echo "  uploads"

# Set permissions
chmod -R 755 storage 2>/dev/null
chmod -R 755 uploads 2>/dev/null

echo "  Permissions set"

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo ""
    echo "Creating .env file..."
    
    APP_KEY=$(openssl rand -hex 32 2>/dev/null || head -c 64 /dev/urandom | od -An -tx1 | tr -d ' \n' | head -c 64)
    
    if [ -z "$APP_KEY" ]; then
        echo "WARNING: Could not generate app key. Using fallback."
        APP_KEY="change_this_to_a_random_string_before_production_$(date +%s)"
    fi
    
    cat > .env << EOF
OV_APP_KEY=$APP_KEY
EOF
    
    echo "  .env created with random app key"
else
    echo ""
    echo ".env file already exists"
fi

# Check if OV_APP_KEY is set
if [ -f .env ]; then
    source .env 2>/dev/null
    if [ -z "$OV_APP_KEY" ]; then
        echo "WARNING: OV_APP_KEY is not set in .env"
    fi
fi

# Check PHP built-in server port
PORT=8080
if lsof -Pi ":$PORT" -sTCP:LISTEN -t >/dev/null 2>/dev/null; then
    echo ""
    echo "WARNING: Port $PORT is already in use."
    echo "  Use a different port: php -S 0.0.0.0:8081 -t public/"
fi

echo ""
echo "========================================="
echo "  Setup Complete"
echo "========================================="
echo ""
echo "Start the server:"
echo "  php -S 0.0.0.0:8080 -t public/"
echo ""
echo "Open in browser:"
echo "  http://localhost:8080"
echo ""
echo "First registered user becomes admin."
echo ""
