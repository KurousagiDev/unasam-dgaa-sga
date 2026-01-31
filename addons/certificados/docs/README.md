# Documentación del Sistema de Certificados

## Índice de Documentación

### 📚 Documentación General

1. **[Sistema de Firmas de Certificados](./sistema-firmas-certificados.md)**
   - Descripción completa del sistema
   - Flujo del proceso
   - Estructura de archivos
   - Rutas y endpoints
   - Modelos y relaciones
   - Criterios de validación

2. **[Guía de Uso](./guia-uso.md)**
   - Instrucciones paso a paso para cada rol
   - Alumno: Crear solicitud y descargar certificado
   - Director de Escuela: Emitir consolidados y constancias
   - DRCA, OGA, SG: Proceso de firmas
   - Administrador: Marcar como emitido

3. **[Implementación Técnica](./implementacion-tecnica.md)**
   - Arquitectura del sistema
   - Flujo de datos detallado
   - Métodos clave del modelo
   - Consultas optimizadas
   - Consideraciones de seguridad
   - Troubleshooting

### 📖 Documentación Existente

- **[Guía de Usuario](./user-guide.md)** - Guía general del módulo
- **[Guía de Instalación](./installation.md)** - Instrucciones de instalación
- **[Guía de Desarrollo](./development.md)** - Información para desarrolladores
- **[API Documentation](./api.md)** - Documentación de APIs

## Resumen del Sistema

El sistema de certificados permite:

1. **Solicitud del Alumno**: Crear solicitudes de certificado (total o parcial)
2. **Validación**: Verificar requisitos (foto, consolidado, no adeudo)
3. **Generación**: Crear certificado PDF base
4. **Firmas Secuenciales**: DRCA → OGA → Secretaría General
5. **Emisión**: Marcar como emitido y disponible para el alumno

## Roles y Responsabilidades

| Rol | Responsabilidades |
|-----|------------------|
| **Alumno** | Crear solicitud, subir foto, descargar certificado final |
| **Director de Escuela** | Emitir consolidado de notas |
| **Biblioteca** | Emitir constancia de no adeudo |
| **DRCA** | Generar certificado base, firmar certificado |
| **OGA** | Firmar certificado (segunda firma) |
| **Secretaría General** | Firmar certificado (tercera firma) |
| **Administrador** | Marcar trámite como emitido |

## Estados del Trámite

- **REGISTRADO**: Solicitud registrada, en proceso
- **OBSERVADO**: Tiene observaciones
- **ANULADO**: Trámite cancelado
- **EMITIDO**: Certificado listo para descarga

## Etapas del Certificado

- **SIN_FIRMAS**: Certificado base generado
- **DRCA_FIRMADO**: Firmado por DRCA
- **OGA_FIRMADO**: Firmado por OGA
- **SG_FIRMADO**: Firmado por Secretaría General (versión final)

## Acceso Rápido

### Para Usuarios
- Ver [Guía de Uso](./guia-uso.md) para instrucciones paso a paso

### Para Desarrolladores
- Ver [Implementación Técnica](./implementacion-tecnica.md) para detalles técnicos
- Ver [Sistema de Firmas](./sistema-firmas-certificados.md) para arquitectura completa

### Para Administradores
- Ver [Guía de Instalación](./installation.md) para configuración
- Ver [Guía de Usuario](./user-guide.md) para operación general

## Contacto y Soporte

Para consultas técnicas o problemas, revisar la sección de Troubleshooting en [Implementación Técnica](./implementacion-tecnica.md).
