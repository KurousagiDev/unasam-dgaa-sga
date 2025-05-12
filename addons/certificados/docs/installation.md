# Guía de Instalación

Esta guía detalla el proceso de instalación del módulo de Certificados para el Sistema de Gestión Académica (SGA).

## Prerrequisitos

Antes de comenzar la instalación, asegúrese de tener instalado:

1. PHP >= 7.4 con las siguientes extensiones:
   - BCMath PHP Extension
   - Ctype PHP Extension
   - JSON PHP Extension
   - Mbstring PHP Extension
   - OpenSSL PHP Extension
   - PDO PHP Extension
   - Tokenizer PHP Extension
   - XML PHP Extension

2. Composer (gestor de dependencias de PHP)
3. wkhtmltopdf (para la generación de PDFs)
4. Acceso a la base de datos SQL Server del SGA

## Instalación del Módulo

### 1. Clonar el Repositorio

```bash
cd /var/www/html/sga/addons
git clone [URL_DEL_REPOSITORIO] certificados
```

### 2. Instalar Dependencias

```bash
cd certificados
composer install
```

### 3. Configurar wkhtmltopdf

1. Instalar wkhtmltopdf en el servidor:
   ```bash
   # Para Ubuntu/Debian
   sudo apt-get install wkhtmltopdf
   
   # Para CentOS/RHEL
   sudo yum install wkhtmltopdf
   ```

2. Crear el archivo de configuración:
   ```bash
   php artisan vendor:publish --provider="Barryvdh\Snappy\ServiceProvider"
   ```

3. Editar `config/snappy.php`:
   ```php
   'pdf' => [
       'enabled' => true,
       'binary'  => '/usr/local/bin/wkhtmltopdf',
       'timeout' => false,
       'options' => [],
       'env'     => [],
   ],
   ```

### 4. Publicar Assets

```bash
php artisan vendor:publish --provider="Certificados\CertificadosServiceProvider"
```

### 5. Configurar Permisos

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 6. Configurar Base de Datos

1. Asegúrese de que las credenciales de la base de datos SQL Server estén correctamente configuradas en el archivo `.env` del SGA.

2. Ejecutar las migraciones:
   ```bash
   php artisan migrate
   ```

## Verificación de la Instalación

1. Acceda al panel de administración del SGA
2. Verifique que el módulo "Certificados" aparezca en el menú
3. Intente generar un certificado de prueba

## Solución de Problemas

### Problemas Comunes

1. **Error al generar PDFs**
   - Verifique que wkhtmltopdf esté instalado correctamente
   - Compruebe los permisos de la carpeta storage
   - Revise los logs en `storage/logs/laravel.log`

2. **Error de conexión a la base de datos**
   - Verifique las credenciales en el archivo `.env`
   - Asegúrese de que el servidor SQL Server esté accesible
   - Compruebe que el usuario tenga los permisos necesarios

3. **Módulo no aparece en el menú**
   - Verifique que el módulo esté habilitado en la configuración del SGA
   - Limpie la caché: `php artisan cache:clear`

## Actualización

Para actualizar el módulo a una nueva versión:

```bash
cd /var/www/html/sga/addons/certificados
git pull origin main
composer update
php artisan migrate
php artisan cache:clear
``` 