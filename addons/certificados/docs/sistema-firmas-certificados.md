# Sistema de Emisión y Firma de Certificados de Estudios

## Descripción General

Sistema completo para la gestión de trámites de certificados de estudios, desde la solicitud inicial del alumno hasta la emisión final del certificado firmado por todas las instancias correspondientes.

## Flujo del Proceso

### 1. Solicitud del Alumno
- El alumno crea una solicitud de certificado (total o parcial)
- Sube su fotografía
- Selecciona cursos (si es parcial)

### 2. Validación y Generación de Documentos
- **Escuela**: Emite el consolidado de notas
- **Biblioteca**: Emite la constancia de no adeudo

### 3. Generación del Certificado Base
- **DRCA**: Valida que todos los requisitos estén completos
- Genera el certificado PDF base (sin firmas)
- Guarda como versión inicial con etapa `SIN_FIRMAS`

### 4. Proceso de Firmas
- **DRCA**: Descarga el certificado base → Firma → Sube versión firmada (`DRCA_FIRMADO`)
- **OGA**: Descarga el certificado firmado por DRCA → Firma → Sube versión firmada (`OGA_FIRMADO`)
- **Secretaría General**: Descarga el certificado firmado por OGA → Firma → Sube versión firmada (`SG_FIRMADO`)

### 5. Emisión Final
- **Administrador**: Marca el trámite como `EMITIDO` cuando todas las firmas están completas
- **Alumno**: Puede descargar el certificado final con todas las firmas

## Estructura de Archivos

### Controladores

#### Admin
- `ListosCertificadoController.php` - Bandeja de trámites listos para generar certificado
- `DrcaFirmasController.php` - Bandeja de firmas de DRCA
- `OgaFirmasController.php` - Bandeja de firmas de OGA
- `SgFirmasController.php` - Bandeja de firmas de Secretaría General
- `CompletosController.php` - Bandeja de trámites completos (listos para emitir)

#### Escuela
- `ConsolidadoController.php` - Emisión de consolidados de notas
- `BibliotecaController.php` - Emisión de constancias de no adeudo

#### Alumno
- `SolicitudController.php` - Gestión de solicitudes del alumno

### Vistas

#### Admin
- `app/admin/listos_certificado/index.blade.php` - Bandeja de trámites listos
- `app/admin/firmas/drca.blade.php` - Bandeja de firmas DRCA
- `app/admin/firmas/oga.blade.php` - Bandeja de firmas OGA
- `app/admin/firmas/sg.blade.php` - Bandeja de firmas Secretaría General
- `app/admin/completos/index.blade.php` - Bandeja de trámites completos

#### Escuela
- `app/escuela/consolidados/index.blade.php` - Lista de trámites para consolidado
- `app/escuela/consolidados/show.blade.php` - Vista del consolidado PDF
- `app/escuela/biblioteca/index.blade.php` - Lista de trámites para no adeudo
- `app/escuela/biblioteca/show.blade.php` - Vista de la constancia de no adeudo PDF

#### Alumno
- `app/alumno/solicitudes/index.blade.php` - Vista principal del alumno
- `app/alumno/solicitudes/create.blade.php` - Formulario de nueva solicitud

### Modelos

- `Tramite.php` - Modelo principal de trámites
- `CertificadoVersion.php` - Modelo de versiones del certificado (firmas)
- `Certificado.php` - Modelo de certificados generados
- `Constancia.php` - Modelo de constancias (consolidados y no adeudos)

## Rutas del Sistema

### Rutas de Alumno
```
GET  /certificaciones/alumno/{alumno}/solicitudes          - Lista de solicitudes
GET  /certificaciones/alumno/{alumno}/solicitudes/create   - Crear nueva solicitud
POST /certificaciones/alumno/{alumno}/solicitudes         - Guardar solicitud
```

### Rutas de Escuela
```
GET  /certificaciones/escuela/{escuela}/consolidados                    - Bandeja de consolidados
GET  /certificaciones/escuela/{escuela}/consolidados/tramites           - API de trámites
POST /certificaciones/escuela/{escuela}/consolidados/{tramite}/generar  - Generar consolidado

GET  /certificaciones/escuela/{escuela}/biblioteca                      - Bandeja de no adeudo
GET  /certificaciones/escuela/{escuela}/biblioteca/tramites             - API de trámites
POST /certificaciones/escuela/{escuela}/biblioteca/{tramite}/generar    - Generar constancia
```

### Rutas de Admin - Listos para Certificado
```
GET  /certificaciones/admin/listos-certificado                          - Bandeja de trámites listos
GET  /certificaciones/admin/listos-certificado/tramites                 - API de trámites
POST /certificaciones/admin/listos-certificado/{tramite}/iniciar-emision - Generar certificado base
GET  /certificaciones/admin/listos-certificado/{tramite}/descargar-certificado - Descargar certificado base
```

### Rutas de Admin - Firmas DRCA
```
GET  /certificaciones/admin/firmas/drca                      - Bandeja de firmas DRCA
GET  /certificaciones/admin/firmas/drca/tramites            - API de trámites
GET  /certificaciones/admin/firmas/drca/{tramite}/descargar - Descargar certificado base
POST /certificaciones/admin/firmas/drca/{tramite}/subir-firmado - Subir certificado firmado
```

### Rutas de Admin - Firmas OGA
```
GET  /certificaciones/admin/firmas/oga                       - Bandeja de firmas OGA
GET  /certificaciones/admin/firmas/oga/tramites            - API de trámites
GET  /certificaciones/admin/firmas/oga/{tramite}/descargar - Descargar certificado firmado por DRCA
POST /certificaciones/admin/firmas/oga/{tramite}/subir-firmado - Subir certificado firmado
```

### Rutas de Admin - Firmas Secretaría General
```
GET  /certificaciones/admin/firmas/sg                       - Bandeja de firmas SG
GET  /certificaciones/admin/firmas/sg/tramites             - API de trámites
GET  /certificaciones/admin/firmas/sg/{tramite}/descargar   - Descargar certificado firmado por OGA
POST /certificaciones/admin/firmas/sg/{tramite}/subir-firmado - Subir certificado firmado
```

### Rutas de Admin - Trámites Completos
```
GET  /certificaciones/admin/completos                       - Bandeja de trámites completos
GET  /certificaciones/admin/completos/tramites             - API de trámites
POST /certificaciones/admin/completos/{tramite}/marcar-emitido - Marcar como emitido
GET  /certificaciones/admin/completos/{tramite}/descargar-certificado - Descargar certificado final
```

## Modelos y Relaciones

### Tramite
- **Tabla**: `certificados.tramites`
- **Relaciones**:
  - `alumno()` - BelongsTo Alumno
  - `versiones()` - HasMany CertificadoVersion
  - `cursos()` - HasMany CursoTramite

- **Estados**:
  - `REGISTRADO` - Solicitud registrada
  - `OBSERVADO` - Tiene observaciones
  - `ANULADO` - Trámite anulado
  - `EMITIDO` - Certificado emitido y disponible

- **Métodos principales**:
  - `tieneConsolidado()` - Verifica si tiene consolidado
  - `tieneNoAdeudoBiblioteca()` - Verifica si tiene constancia de no adeudo
  - `getConsolidadoUuidAttribute()` - Obtiene UUID del consolidado
  - `getNoAdeudoBibliotecaUuidAttribute()` - Obtiene UUID de no adeudo
  - `getCertificadoFinal()` - Obtiene la versión final del certificado (SG_FIRMADO)
  - `getCertificadoFinalUrl()` - Obtiene URL del certificado final

### CertificadoVersion
- **Tabla**: `certificados.certificado_versiones`
- **Etapas**:
  - `SIN_FIRMAS` - Certificado base sin firmas
  - `DRCA_FIRMADO` - Firmado por DRCA
  - `OGA_FIRMADO` - Firmado por OGA
  - `SG_FIRMADO` - Firmado por Secretaría General

- **Relaciones**:
  - `tramite()` - BelongsTo Tramite

## Criterios de Validación

### Trámite "Listo para Certificado"
Un trámite está listo cuando:
- No está anulado
- Corresponde al semestre seleccionado
- El estudiante cargó su foto (`foto_url` no vacío)
- La Escuela emitió el consolidado de notas (`tieneConsolidado()`)
- La Biblioteca emitió la constancia de no adeudo (`tieneNoAdeudoBiblioteca()`)

### Trámite "Completo"
Un trámite está completo cuando:
- Tiene todos los requisitos (foto, consolidado, no adeudo)
- Tiene todas las firmas:
  - Versión con etapa `DRCA_FIRMADO`
  - Versión con etapa `OGA_FIRMADO`
  - Versión con etapa `SG_FIRMADO`
- Estado diferente a `EMITIDO` y `ANULADO`

### Bandeja DRCA (Firmas)
Muestra trámites que:
- Tienen certificado base (`SIN_FIRMAS`)
- Aún no tienen firma de DRCA (`DRCA_FIRMADO`)

### Bandeja OGA (Firmas)
Muestra trámites que:
- Tienen certificado firmado por DRCA (`DRCA_FIRMADO`)
- Aún no tienen firma de OGA (`OGA_FIRMADO`)

### Bandeja Secretaría General (Firmas)
Muestra trámites que:
- Tienen certificado firmado por OGA (`OGA_FIRMADO`)
- Aún no tienen firma de SG (`SG_FIRMADO`)

## Almacenamiento de Archivos

### Estructura de Directorios
```
public/
  res/
    certificados/
      {uuid}.pdf                    - Certificados base
      firmados/
        drca/
          certificado_drca_firmado_{timestamp}.pdf
        oga/
          certificado_oga_firmado_{timestamp}.pdf
        sg/
          certificado_sg_firmado_{timestamp}.pdf

storage/
  app/
    public/
      constancias/
        consolidado/{semestre}/
          {codigo}.pdf
        no_adeudo_biblioteca/{semestre}/
          {codigo}.pdf
```

## Funcionalidades por Rol

### Alumno
- Crear solicitud de certificado
- Ver estado de su trámite
- Ver seguimiento del proceso
- Descargar consolidado y constancia de no adeudo
- **Descargar certificado final** (cuando está `EMITIDO`)

### Director de Escuela
- Ver trámites pendientes de consolidado
- Generar consolidado de notas (PDF con QR)
- Ver trámites pendientes de no adeudo
- Generar constancia de no adeudo (PDF con QR)

### DRCA
- Ver trámites listos para certificado
- Generar certificado base (sin firmas)
- Ver trámites pendientes de firma DRCA
- Descargar certificado base
- Subir certificado firmado por DRCA

### OGA
- Ver trámites pendientes de firma OGA
- Descargar certificado firmado por DRCA
- Subir certificado firmado por OGA

### Secretaría General
- Ver trámites pendientes de firma SG
- Descargar certificado firmado por OGA
- Subir certificado firmado por SG

### Administrador (Completos)
- Ver trámites completos (con todas las firmas)
- Descargar certificado final
- Marcar trámite como emitido

## Características Técnicas

### Compatibilidad
- Laravel 5.2
- Vue.js 3 (en algunas vistas)
- Quasar Framework para UI

### Generación de PDFs
- Usa `Barryvdh\Snappy\Facades\SnappyPdf`
- Formato A4
- Incluye códigos QR para verificación

### Códigos QR
- Apuntan a `/constancias/verificar/{uuid}`
- Nivel de corrección de errores: L o M
- Tamaño variable según documento

### Validaciones
- Archivos PDF para certificados firmados
- Tamaño máximo: 10MB
- Validación de requisitos antes de cada paso

## Notas de Implementación

### Sin Transacciones de Base de Datos
El proyecto no usa `DB::beginTransaction()` ni `DB::rollBack()` debido a configuración. Todas las operaciones se ejecutan directamente.

### Almacenamiento de UUIDs
- Los consolidados y constancias de no adeudo almacenan solo el UUID en los campos `consolidado_url` y `no_adeudo_biblioteca_url`
- Las URLs de verificación se construyen dinámicamente usando accessors del modelo

### Versiones de Certificados
- Cada etapa de firma crea una nueva versión en `certificado_versiones`
- Se mantiene el historial completo de versiones
- La versión final (SG_FIRMADO) es la que se entrega al alumno

## Próximos Pasos Sugeridos

1. Implementar notificaciones por email en cada etapa
2. Agregar reportes de trámites por período
3. Implementar búsqueda avanzada en las bandejas
4. Agregar exportación a Excel de listados
5. Implementar auditoría de cambios de estado
