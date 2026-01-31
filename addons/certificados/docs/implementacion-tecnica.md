# Documentación Técnica - Implementación del Sistema de Firmas

## Arquitectura del Sistema

### Patrón de Diseño
El sistema sigue un patrón MVC (Model-View-Controller) con separación clara de responsabilidades:

- **Modelos**: Lógica de negocio y acceso a datos
- **Controladores**: Lógica de aplicación y coordinación
- **Vistas**: Presentación y UI (Blade + Vue.js)

### Estructura de Datos

#### Tabla: `certificados.tramites`
Almacena las solicitudes de certificado:
```sql
- id (PK)
- alumno_id (FK)
- semestre
- tipo (TOTAL/PARCIAL)
- estado (REGISTRADO/OBSERVADO/ANULADO/EMITIDO)
- foto_url
- consolidado_url (UUID)
- no_adeudo_biblioteca_url (UUID)
- fecha
- observacion
```

#### Tabla: `certificados.certificado_versiones`
Almacena las versiones firmadas del certificado:
```sql
- id (PK)
- tramite_id (FK)
- etapa (SIN_FIRMAS/DRCA_FIRMADO/OGA_FIRMADO/SG_FIRMADO)
- documento_url (ruta del archivo)
- user_id
- user_type
- fecha
```

## Flujo de Datos

### 1. Generación del Certificado Base

**Controlador**: `ListosCertificadoController@iniciarEmision`

**Proceso**:
1. Valida requisitos (foto, consolidado, no adeudo)
2. Obtiene cursos del alumno mediante procedimiento almacenado
3. Genera PDF usando vista `pregrado/print.blade.php`
4. Crea registro en `certificados.certificados`
5. Crea versión inicial en `certificado_versiones` con etapa `SIN_FIRMAS`

**Archivo generado**: `res/certificados/{uuid}.pdf`

### 2. Proceso de Firmas

Cada actor sigue el mismo patrón:

1. **Descarga**: Obtiene la última versión de la etapa anterior
2. **Firma**: Proceso externo (fuera del sistema)
3. **Subida**: Crea nueva versión con la etapa correspondiente

**Ejemplo DRCA**:
- Descarga: Versión con `SIN_FIRMAS`
- Sube: Nueva versión con `DRCA_FIRMADO`
- Archivo: `res/certificados/firmados/drca/certificado_drca_firmado_{timestamp}.pdf`

**Ejemplo OGA**:
- Descarga: Última versión con `DRCA_FIRMADO`
- Sube: Nueva versión con `OGA_FIRMADO`
- Archivo: `res/certificados/firmados/oga/certificado_oga_firmado_{timestamp}.pdf`

**Ejemplo SG**:
- Descarga: Última versión con `OGA_FIRMADO`
- Sube: Nueva versión con `SG_FIRMADO`
- Archivo: `res/certificados/firmados/sg/certificado_sg_firmado_{timestamp}.pdf`

### 3. Emisión Final

**Controlador**: `CompletosController@marcarEmitido`

**Proceso**:
1. Valida que el trámite tenga todas las firmas
2. Cambia estado a `EMITIDO`
3. El alumno puede descargar la versión final (`SG_FIRMADO`)

## Métodos Clave del Modelo Tramite

### Accessors y Helpers

```php
// Verificación de requisitos
tieneConsolidado() : bool
tieneNoAdeudoBiblioteca() : bool

// UUIDs de constancias
getConsolidadoUuidAttribute() : string|null
getNoAdeudoBibliotecaUuidAttribute() : string|null

// URLs de verificación
getConsolidadoVerificacionUrl() : string|null
getNoAdeudoBibliotecaVerificacionUrl() : string|null

// Certificado final
getCertificadoFinal() : CertificadoVersion|null
getCertificadoFinalUrl() : string|null
```

### Relaciones

```php
// Relación con alumno
alumno() : BelongsTo

// Relación con versiones del certificado
versiones() : HasMany CertificadoVersion

// Relación con cursos (si es parcial)
cursos() : HasMany CursoTramite
```

## Validaciones Implementadas

### Antes de Generar Certificado Base
- Trámite no anulado
- Foto cargada
- Consolidado emitido
- Constancia de no adeudo emitida
- No existe certificado base previo

### Antes de Subir Certificado Firmado
- Existe versión de la etapa anterior
- Archivo es PDF
- Archivo no excede 10MB

### Antes de Marcar como Emitido
- Tiene foto
- Tiene consolidado
- Tiene no adeudo
- Tiene firma DRCA
- Tiene firma OGA
- Tiene firma SG

## Consultas Optimizadas

### Bandeja de Listos
```php
Tramite::where('semestre', $semestre)
    ->where('estado', '!=', ESTADO_ANULADO)
    ->whereHas('versiones', function($q) {
        $q->where('etapa', ETAPA_SIN_FIRMAS);
    })
    ->whereDoesntHave('versiones', function($q) {
        $q->where('etapa', ETAPA_DRCA_FIRMADO);
    })
```

### Bandeja de Completos
```php
Tramite::where('semestre', $semestre)
    ->where('estado', '!=', ESTADO_ANULADO)
    ->where('estado', '!=', ESTADO_EMITIDO)
    ->whereHas('versiones', function($q) {
        $q->where('etapa', ETAPA_SG_FIRMADO);
    })
```

## Manejo de Archivos

### Subida de Certificados Firmados
- Validación de tipo MIME y extensión
- Generación de nombres únicos con timestamp
- Creación automática de directorios
- Almacenamiento en `public_path()` para acceso directo

### Descarga de Certificados
- Verificación de existencia del archivo
- Nombres descriptivos para descarga
- Respuesta HTTP con headers apropiados

## Integración con Procedimientos Almacenados

### Cursos del Alumno
```sql
EXEC sga.kw_certificado_show @alumno, @escuela
```

### Trámites Pendientes (Escuela)
```sql
EXEC certificados.usako_tramites_pendientes_escuela @escuela, @semestre
```

### Trámites Pendientes (Biblioteca)
```sql
EXEC certificados.usako_tramites_pendientes_biblioteca @escuela, @semestre
```

## Consideraciones de Seguridad

### Validación de Archivos
- Solo se aceptan PDFs
- Validación de extensión y MIME type
- Límite de tamaño (10MB)

### Control de Acceso
- Middleware `auth:admin` para bandejas administrativas
- Middleware `auth:admin,alumno` para vistas del alumno
- Filtrado por escuela para directores

### Integridad de Datos
- Validación de requisitos antes de cada paso
- Verificación de existencia de versiones anteriores
- No se permiten saltos de etapas

## Mejoras Futuras Sugeridas

### Performance
- Cache de consultas frecuentes
- Indexación de campos de búsqueda
- Paginación optimizada

### Funcionalidad
- Notificaciones automáticas por email
- Historial de cambios de estado
- Reportes y estadísticas
- Exportación a Excel

### Seguridad
- Logs de auditoría
- Validación de firmas digitales
- Encriptación de archivos sensibles

## Troubleshooting

### Problema: No aparecen trámites en la bandeja
**Solución**: Verificar que:
- El semestre sea correcto
- Los trámites tengan los requisitos necesarios
- No estén anulados o ya emitidos

### Problema: Error al subir certificado firmado
**Solución**: Verificar que:
- El archivo sea PDF válido
- No exceda 10MB
- Exista la versión anterior

### Problema: Alumno no ve certificado final
**Solución**: Verificar que:
- El trámite esté en estado `EMITIDO`
- Exista versión con etapa `SG_FIRMADO`
- El archivo exista en la ruta especificada
