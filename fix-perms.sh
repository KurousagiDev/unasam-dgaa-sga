#!/usr/bin/env bash

APP_PATH="/var/www/html/sga"
APP_USER="mayolosga"      # <-- cámbialo por tu usuario de trabajo, ej: mayolo
WEB_GROUP="www-data"       # <-- si tu PHP/Apache usa otro, cámbialo

echo "Corrigiendo ownership general..."
chown -R $APP_USER:$WEB_GROUP "$APP_PATH"

echo "Permisos base (archivos 644, directorios 755)..."
find "$APP_PATH" -type d -exec chmod 755 {} \;
find "$APP_PATH" -type f -exec chmod 644 {} \;

echo "Permisos especiales para carpetas que deben ser escribibles..."
for dir in \
    storage \
    bootstrap/cache \
    public/storage \
    public/res \
    public/res/fotos
do
    if [ -d "$APP_PATH/$dir" ]; then
        echo " -> $dir"
        chmod -R 775 "$APP_PATH/$dir"
        find "$APP_PATH/$dir" -type d -exec chmod g+s {} \;
    fi
done

echo "Listo."
