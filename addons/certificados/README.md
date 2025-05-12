# Certificados - Sistema de Gestión de Certificados Académicos

Este módulo es un addon del Sistema de Gestión Académica (SGA) que permite la generación y gestión de certificados académicos para estudiantes de pregrado.

## Características Principales

- Búsqueda de estudiantes por código, nombre o DNI
- Generación de certificados académicos en formato PDF
- Soporte para certificados con y sin equivalencias
- Opción para incluir horas de clase en los certificados
- Sistema de numeración automática de certificados
- Verificación de autenticidad mediante UUID
- Historial de certificados generados por año

## Requisitos

- PHP >= 7.4
- Laravel Framework
- SQL Server (para la conexión a la base de datos del SGA)
- wkhtmltopdf (para la generación de PDFs)

## Instalación

1. Clonar el repositorio en la carpeta `addons` del SGA:
```bash
cd /var/www/html/sga/addons
git clone [URL_DEL_REPOSITORIO] certificados
```

2. Instalar las dependencias:
```bash
composer require barryvdh/laravel-snappy
```

3. Configurar wkhtmltopdf en el archivo `config/snappy.php`:
```php
'pdf' => [
    'enabled' => true,
    'binary'  => '/usr/local/bin/wkhtmltopdf',
    'timeout' => false,
    'options' => [],
    'env'     => [],
],
```

4. Publicar los assets:
```bash
php artisan vendor:publish --provider="Certificados\CertificadosServiceProvider"
```

## Uso

1. Acceder al módulo a través del menú principal del SGA
2. Buscar un estudiante usando el buscador (mínimo 4 caracteres)
3. Seleccionar el estudiante para ver sus cursos
4. Generar el certificado con las opciones deseadas

## Documentación

La documentación detallada se encuentra en la carpeta `docs/`:

- [Guía de Instalación](docs/installation.md)
- [Guía de Usuario](docs/user-guide.md)
- [Guía de Desarrollo](docs/development.md)
- [API Reference](docs/api.md)

## Soporte

Para reportar problemas o solicitar nuevas características, por favor crear un issue en el repositorio del proyecto.

## Licencia

Este proyecto es parte del Sistema de Gestión Académica y está sujeto a sus términos de licencia. 