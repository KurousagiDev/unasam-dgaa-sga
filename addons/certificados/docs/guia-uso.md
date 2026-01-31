# Guía de Uso - Sistema de Certificados

## Para el Alumno

### Crear una Solicitud

1. Acceder a "Solicitudes de certificados" desde el menú
2. Hacer clic en "Iniciar nueva solicitud"
3. Completar el formulario:
   - Seleccionar tipo de certificado (Total o Parcial)
   - Si es parcial, seleccionar los cursos
   - Subir fotografía (JPG o PNG, máximo 5MB)
4. Enviar la solicitud

### Seguimiento del Trámite

En la vista principal puedes ver:
- Estado actual del trámite
- Requisitos cumplidos (foto, consolidado, no adeudo)
- Seguimiento del proceso de firmas
- Descargar documentos disponibles

### Descargar Certificado Final

Cuando el trámite esté en estado **EMITIDO**:
1. Aparecerá una sección destacada "Certificado de Estudios"
2. Hacer clic en el botón de descarga
3. Se descargará el PDF con todas las firmas

## Para el Director de Escuela

### Emitir Consolidado de Notas

1. Acceder a "Consolidado de Notas" desde el menú
2. Seleccionar escuela y semestre
3. Ver la lista de trámites pendientes
4. Para cada trámite:
   - Revisar la información del alumno
   - Hacer clic en "Generar consolidado"
   - El sistema genera el PDF con QR code
   - El consolidado queda disponible para el alumno

### Emitir Constancia de No Adeudo

1. Acceder a "Biblioteca" desde el menú
2. Seleccionar escuela y semestre
3. Ver la lista de trámites pendientes
4. Para cada trámite:
   - Hacer clic en "Generar constancia"
   - El sistema genera el PDF con QR code
   - La constancia queda disponible para el alumno

## Para DRCA

### Generar Certificado Base

1. Acceder a "Listos para Certificado"
2. Seleccionar escuela y semestre (opcional)
3. Ver trámites que cumplen todos los requisitos
4. Para cada trámite listo:
   - Revisar que todo esté correcto
   - Hacer clic en "Iniciar emisión"
   - El sistema genera el certificado PDF base
   - El trámite queda listo para firma

### Firmar Certificado

1. Acceder a "Bandeja DRCA" (Firmas)
2. Seleccionar escuela y semestre (opcional)
3. Ver trámites con certificado base pendiente de firma
4. Para cada trámite:
   - Hacer clic en "Descargar" para obtener el PDF base
   - Firmar el documento fuera del sistema
   - Hacer clic en "Subir firmado"
   - Seleccionar el PDF firmado
   - Confirmar la subida
   - El trámite queda listo para OGA

## Para OGA

### Firmar Certificado

1. Acceder a "Bandeja OGA" (Firmas)
2. Seleccionar escuela y semestre (opcional)
3. Ver trámites con certificado firmado por DRCA pendiente de firma
4. Para cada trámite:
   - Hacer clic en "Descargar" para obtener el PDF firmado por DRCA
   - Firmar el documento fuera del sistema
   - Hacer clic en "Subir firmado"
   - Seleccionar el PDF firmado
   - Confirmar la subida
   - El trámite queda listo para Secretaría General

## Para Secretaría General

### Firmar Certificado

1. Acceder a "Bandeja Secretaría" (Firmas)
2. Seleccionar escuela y semestre (opcional)
3. Ver trámites con certificado firmado por OGA pendiente de firma
4. Para cada trámite:
   - Hacer clic en "Descargar" para obtener el PDF firmado por OGA
   - Firmar el documento fuera del sistema
   - Hacer clic en "Subir firmado"
   - Seleccionar el PDF firmado
   - Confirmar la subida
   - El trámite queda completo

## Para Administrador (Trámites Completos)

### Marcar Trámite como Emitido

1. Acceder a "Trámites Completos"
2. Seleccionar escuela y semestre (opcional)
3. Ver trámites con todas las firmas completas
4. Para cada trámite:
   - Revisar que todo esté correcto
   - Opcional: Descargar el certificado final para verificación
   - Hacer clic en "Marcar como emitido"
   - Confirmar la acción
   - El trámite queda disponible para el alumno

## Indicadores Visuales

### En las Bandejas

- **✓ Verde**: Requisito o firma completada
- **✗ Rojo**: Requisito o firma pendiente
- **Badge Verde**: Trámite listo/completo
- **Badge Naranja**: Trámite incompleto
- **Badge Azul**: Estado normal

### Estados del Trámite

- **REGISTRADO**: Solicitud registrada, en proceso
- **OBSERVADO**: Tiene observaciones que resolver
- **ANULADO**: Trámite cancelado
- **EMITIDO**: Certificado listo para descarga del alumno

## Filtros Disponibles

Todas las bandejas permiten:
- Filtrar por escuela (opcional)
- Filtrar por semestre
- Buscar por texto (nombre, código, etc.)
- Ordenar columnas
- Paginación (15 registros por página)

## Verificación de Documentos

Todos los documentos generados (consolidados, constancias, certificados) incluyen:
- Código QR para verificación digital
- URL de verificación visible
- Información de validez para trámites digitales

La verificación se realiza en: `/constancias/verificar/{uuid}`
