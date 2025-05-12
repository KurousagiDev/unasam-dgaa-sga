# API Reference

Esta documentación detalla los endpoints y funcionalidades disponibles en el módulo de Certificados.

## Autenticación

Todos los endpoints requieren autenticación mediante el sistema de autenticación del SGA.

```http
Authorization: Bearer {token}
```

## Endpoints

### Búsqueda de Estudiantes

```http
GET /certificados/pregrado
```

#### Parámetros de Consulta

| Parámetro | Tipo    | Requerido | Descripción                                    |
|-----------|---------|-----------|------------------------------------------------|
| q         | string  | Sí        | Criterio de búsqueda (mínimo 4 caracteres)     |
| a         | boolean | No        | Filtrar solo estudiantes activos (default: true) |

#### Respuesta

```json
{
    "criterio": "string",
    "resultados": [
        {
            "alumno": "string",
            "NombreCompleto": "string",
            "Activo": boolean,
            "Escuela": "string",
            "Dni": "string",
            "Varon": boolean
        }
    ],
    "activos": boolean
}
```

### Detalles del Estudiante

```http
GET /certificados/pregrado/{alumno}
```

#### Parámetros de Ruta

| Parámetro | Tipo   | Descripción                    |
|-----------|--------|--------------------------------|
| alumno    | string | Código del estudiante          |

#### Respuesta

```json
{
    "alumno": {
        "id": integer,
        "alumno": "string",
        "NombreCompleto": "string",
        "Escuela": "string",
        "Dni": "string"
    },
    "cursos": [
        {
            "codigo": "string",
            "nombre": "string",
            "creditos": integer,
            "nota": float,
            "ciclo": "string"
        }
    ],
    "numero": integer
}
```

### Generación de Certificado

```http
POST /certificados/pregrado/{alumno}/imprimir
```

#### Parámetros de Ruta

| Parámetro | Tipo   | Descripción                    |
|-----------|--------|--------------------------------|
| alumno    | string | Código del estudiante          |

#### Parámetros de Cuerpo

| Parámetro            | Tipo    | Requerido | Descripción                                    |
|----------------------|---------|-----------|------------------------------------------------|
| numero              | integer | Sí        | Número del certificado                         |
| con_equivalencias   | boolean | No        | Incluir equivalencias (default: false)         |
| con_horas           | boolean | No        | Incluir horas de clase (default: false)        |

#### Respuesta

```http
Content-Type: application/pdf
Content-Disposition: inline; filename="certificado.pdf"
```

### Verificación de Certificado

```http
GET /certificados/verificar/{uuid}
```

#### Parámetros de Ruta

| Parámetro | Tipo   | Descripción                    |
|-----------|--------|--------------------------------|
| uuid      | string | UUID único del certificado     |

#### Respuesta

```http
Content-Type: application/pdf
Content-Disposition: attachment; filename="certificado.pdf"
```

### Historial de Certificados

```http
GET /certificados/pregrado/all
```

#### Respuesta

```json
{
    "certificados": [
        {
            "id": integer,
            "numero": integer,
            "uuid": "string",
            "tipo": "string",
            "nivel": "string",
            "anio": integer,
            "created_at": "datetime",
            "alumno": {
                "id": integer,
                "NombreCompleto": "string",
                "Alumno": "string"
            }
        }
    ]
}
```

### Años Disponibles

```http
GET /certificados/pregrado/anios
```

#### Respuesta

```json
{
    "anios": ["integer"],
    "anio": integer
}
```

### Certificados por Año

```http
GET /certificados/pregrado/certificados
```

#### Parámetros de Consulta

| Parámetro | Tipo    | Requerido | Descripción                    |
|-----------|---------|-----------|--------------------------------|
| anio      | integer | Sí        | Año académico                  |

#### Respuesta

```json
{
    "certificados": [
        {
            "id": integer,
            "numero": integer,
            "uuid": "string",
            "tipo": "string",
            "nivel": "string",
            "anio": integer,
            "created_at": "datetime",
            "nombre_completo": "string",
            "codigo": "string"
        }
    ]
}
```

## Códigos de Estado

| Código | Descripción                                    |
|--------|------------------------------------------------|
| 200    | OK - La solicitud se completó exitosamente     |
| 400    | Bad Request - Parámetros inválidos             |
| 401    | Unauthorized - No autenticado                  |
| 403    | Forbidden - No tiene permisos                  |
| 404    | Not Found - Recurso no encontrado              |
| 500    | Internal Server Error - Error del servidor     |

## Ejemplos de Uso

### Búsqueda de Estudiantes

```bash
curl -X GET "https://sga.example.com/certificados/pregrado?q=2023&a=true" \
     -H "Authorization: Bearer {token}"
```

### Generación de Certificado

```bash
curl -X POST "https://sga.example.com/certificados/pregrado/2023001/imprimir" \
     -H "Authorization: Bearer {token}" \
     -H "Content-Type: application/json" \
     -d '{
         "numero": 123,
         "con_equivalencias": true,
         "con_horas": false
     }'
```

### Verificación de Certificado

```bash
curl -X GET "https://sga.example.com/certificados/verificar/123e4567-e89b-12d3-a456-426614174000" \
     -H "Authorization: Bearer {token}"
```

## Notas Adicionales

1. **Límites de Tasa**
   - 100 solicitudes por minuto por IP
   - 1000 solicitudes por hora por usuario

2. **Formato de Fechas**
   - Todas las fechas están en formato ISO 8601
   - Zona horaria: UTC

3. **Paginación**
   - Los endpoints que devuelven listas soportan paginación
   - Parámetros: `page` y `per_page`
   - Default: 15 items por página

4. **Versiones**
   - La versión actual de la API es v1
   - Incluir en el header: `Accept: application/vnd.sga.v1+json` 