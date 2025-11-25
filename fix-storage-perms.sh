#!/usr/bin/env bash
# Fix storage permissions for Laravel

APP_PATH="/var/www/html/sga"
APP_USER="mayolosga"
WEB_GROUP="www-data"

echo "Fixing storage permissions..."

# Fix ownership
echo "Setting ownership to $APP_USER:$WEB_GROUP..."
chown -R $APP_USER:$WEB_GROUP "$APP_PATH/storage"
chown -R $APP_USER:$WEB_GROUP "$APP_PATH/bootstrap/cache"

# Fix permissions - directories should be 775, files should be 664
echo "Setting directory permissions to 775..."
find "$APP_PATH/storage" -type d -exec chmod 775 {} \;
find "$APP_PATH/bootstrap/cache" -type d -exec chmod 775 {} \;

echo "Setting file permissions to 664..."
find "$APP_PATH/storage" -type f -exec chmod 664 {} \;
find "$APP_PATH/bootstrap/cache" -type f -exec chmod 664 {} \;

# Set setgid bit on directories so new files inherit group
echo "Setting setgid bit on directories..."
find "$APP_PATH/storage" -type d -exec chmod g+s {} \;
find "$APP_PATH/bootstrap/cache" -type d -exec chmod g+s {} \;

echo "Done! Storage permissions fixed."
