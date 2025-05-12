# Guía de Desarrollo

Esta guía está dirigida a desarrolladores que deseen contribuir o modificar el módulo de Certificados del SGA.

## Estructura del Proyecto

```
certificados/
├── Http/
│   └── Controllers/
│       └── PregradoController.php
├── Models/
│   └── Certificado.php
├── Services/
│   └── DigitalSignatureService.php
├── resources/
│   └── views/
│       └── app/
│           └── pregrado/
│               ├── index.blade.php
│               ├── show.blade.php
│               └── print.blade.php
└── routes/
    └── web.php
```

## Arquitectura

El módulo sigue el patrón MVC (Model-View-Controller) y utiliza los siguientes componentes principales:

### Controladores

- `PregradoController`: Maneja la lógica de negocio para certificados de pregrado
  - Búsqueda de estudiantes
  - Generación de certificados
  - Gestión del historial

### Modelos

- `Certificado`: Representa un certificado en la base de datos
  - Almacena información del certificado
  - Maneja la relación con el estudiante
  - Gestiona el UUID único

### Servicios

- `DigitalSignatureService`: Maneja la firma digital de certificados
  - Generación de firmas
  - Verificación de autenticidad

## Desarrollo Local

### Configuración del Entorno

1. Clonar el repositorio:
```bash
git clone [URL_DEL_REPOSITORIO] certificados
cd certificados
```

2. Instalar dependencias:
```bash
composer install
```

3. Configurar el entorno:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar la base de datos:
```bash
php artisan migrate
php artisan db:seed
```

### Convenciones de Código

1. **PHP**
   - PSR-4 para autoloading
   - PSR-12 para estilo de código
   - PHPDoc para documentación

2. **Blade Templates**
   - Componentes reutilizables
   - Layouts consistentes
   - Nombres descriptivos

3. **JavaScript**
   - ES6+ syntax
   - Módulos separados
   - Comentarios JSDoc

### Pruebas

1. **PHPUnit**
```bash
php artisan test
```

## Flujo de Trabajo

### 1. Desarrollo de Características

1. Crear una rama:
```bash
git checkout -b feature/nueva-caracteristica
```

2. Desarrollar la característica
3. Escribir pruebas
4. Documentar cambios

### 2. Revisión de Código

1. Crear Pull Request
2. Asegurar que pase las pruebas
3. Solicitar revisión
4. Resolver comentarios

### 3. Despliegue

1. Merge a main
2. Ejecutar migraciones
3. Actualizar documentación
4. Desplegar cambios

## API Reference

### Endpoints Principales

1. **Búsqueda de Estudiantes**
```php
GET /certificados/pregrado
Query Parameters:
- q: string (mínimo 4 caracteres)
- a: boolean (activos)
```

2. **Generación de Certificado**
```php
POST /certificados/pregrado/{alumno}/imprimir
Parameters:
- numero: integer
- con_equivalencias: boolean
- con_horas: boolean
```

3. **Verificación de Certificado**
```php
GET /certificados/verificar/{uuid}
```

## Mejores Prácticas

### Seguridad

1. **Validación de Datos**
   - Usar Form Requests
   - Sanitizar inputs
   - Validar permisos

2. **Autenticación**
   - Middleware de autenticación
   - Roles y permisos
   - Tokens seguros

3. **Protección de Datos**
   - Encriptación de datos sensibles
   - Logs de auditoría
   - Backups regulares

### Rendimiento

1. **Optimización de Consultas**
   - Eager loading
   - Índices en BD
   - Caché cuando sea posible

2. **Generación de PDFs**
   - Cola de trabajos
   - Compresión de imágenes
   - Caché de templates

### Mantenibilidad

1. **Código Limpio**
   - Principios SOLID
   - DRY (Don't Repeat Yourself)
   - KISS (Keep It Simple, Stupid)

2. **Documentación**
   - Comentarios claros
   - README actualizado
   - Changelog mantenido

## Depuración

### Herramientas

1. **Laravel Debug Bar**
   - Instalación: `composer require barryvdh/laravel-debugbar --dev`
   - Uso: Automático en desarrollo

2. **Laravel Telescope**
   - Instalación: `composer require laravel/telescope --dev`
   - Uso: `/telescope` en desarrollo

### Logs

1. **Laravel Log**
   - Ubicación: `storage/logs/laravel.log`
   - Niveles: debug, info, warning, error

2. **Custom Logs**
   - Crear canales específicos
   - Rotación de logs
   - Monitoreo de errores

## Contribución

1. Fork el repositorio
2. Crear rama de feature
3. Commit cambios
4. Push a la rama
5. Crear Pull Request

## Recursos Adicionales

- [Documentación de Laravel](https://laravel.com/docs)
- [Documentación del SGA]([URL_DOC_SGA])
- [Guía de Estilo PHP](https://www.php-fig.org/psr/psr-12/) 