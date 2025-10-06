# API de Usuarios - Documentación

## Descripción General

Esta API proporciona acceso a la información de usuarios del sistema SGA, incluyendo alumnos, docentes (trabajadores) y usuarios administrativos. Todas las rutas están protegidas mediante un token de autenticación.

## Autenticación

Todas las rutas requieren el parámetro `apitoken` con el valor predefinido:
- **Token**: `sga_api_token_2024`
- **Parámetro**: `?apitoken=sga_api_token_2024`

## Endpoints Disponibles

### 1. Obtener Alumnos

**Endpoint:** `GET /api/usuarios/alumnos`

**Descripción:** Obtiene la lista de alumnos con información de facultad.

**Parámetros:**
- `apitoken` (requerido): Token de autenticación
- `activo` (opcional): Filtrar por estado activo
  - `1`: Solo alumnos activos
  - `0`: Solo alumnos inactivos
  - Sin parámetro: Todos los alumnos

**Ejemplo de uso:**
```bash
# Todos los alumnos
GET /api/usuarios/alumnos?apitoken=sga_api_token_2024

# Solo alumnos activos
GET /api/usuarios/alumnos?apitoken=sga_api_token_2024&activo=1

# Solo alumnos inactivos
GET /api/usuarios/alumnos?apitoken=sga_api_token_2024&activo=0
```

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "username": "221.2504.009",
      "nombre_completo": "JUAN PEREZ GARCIA",
      "correo_institucional": "jperez@unp.edu.pe",
      "facultad": "FACULTAD DE INGENIERÍA",
      "tipo": "Alumno",
      "activo": true
    }
  ],
  "total": 1,
  "filtros": {
    "activo": 1
  }
}
```

**Campos de respuesta:**
- `username`: Código del alumno
- `nombre_completo`: Nombre completo del alumno
- `correo_institucional`: Correo institucional
- `facultad`: Nombre de la facultad
- `tipo`: Tipo de usuario (siempre "Alumno")
- `activo`: Estado activo/inactivo (boolean)

---

### 2. Obtener Docentes

**Endpoint:** `GET /api/usuarios/docentes`

**Descripción:** Obtiene la lista de trabajadores/docentes con información de facultad.

**Parámetros:**
- `apitoken` (requerido): Token de autenticación

**Ejemplo de uso:**
```bash
GET /api/usuarios/docentes?apitoken=sga_api_token_2024
```

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "username": "12345678",
      "codigo": "T001",
      "nombre_completo": "MARIA GONZALEZ LOPEZ",
      "correo_institucional": "mgonzalez@unp.edu.pe",
      "facultad": "FACULTAD DE INGENIERÍA",
      "tipo": "Trabajador"
    }
  ],
  "total": 1
}
```

**Campos de respuesta:**
- `username`: DNI del trabajador
- `codigo`: Código del trabajador
- `nombre_completo`: Nombre completo del trabajador
- `correo_institucional`: Correo institucional
- `facultad`: Nombre de la facultad
- `tipo`: Tipo de usuario (siempre "Trabajador")

---

### 3. Obtener Usuarios Administrativos

**Endpoint:** `GET /api/usuarios/administrativos`

**Descripción:** Obtiene la lista de usuarios administrativos del sistema.

**Parámetros:**
- `apitoken` (requerido): Token de autenticación

**Ejemplo de uso:**
```bash
GET /api/usuarios/administrativos?apitoken=sga_api_token_2024
```

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "username": "49",
      "nombre_completo": "admin",
      "tipo": "User"
    }
  ],
  "total": 1
}
```

**Campos de respuesta:**
- `username`: ID del usuario administrativo
- `nombre_completo`: Nombre de usuario
- `tipo`: Tipo de usuario (siempre "User")

---

## Códigos de Error

### 401 - No Autorizado
```json
{
  "error": "Invalid or missing API token"
}
```

**Causas:**
- Token faltante
- Token inválido

---

## Ejemplos de Uso con cURL

### Obtener todos los alumnos activos
```bash
curl -X GET "http://tu-dominio.com/api/usuarios/alumnos?apitoken=sga_api_token_2024&activo=1"
```

### Obtener todos los docentes
```bash
curl -X GET "http://tu-dominio.com/api/usuarios/docentes?apitoken=sga_api_token_2024"
```

### Obtener usuarios administrativos
```bash
curl -X GET "http://tu-dominio.com/api/usuarios/administrativos?apitoken=sga_api_token_2024"
```

---

## Ejemplos de Uso con JavaScript (Fetch)

```javascript
// Obtener alumnos activos
async function obtenerAlumnosActivos() {
  try {
    const response = await fetch('/api/usuarios/alumnos?apitoken=sga_api_token_2024&activo=1');
    const data = await response.json();
    
    if (data.success) {
      console.log('Alumnos:', data.data);
      console.log('Total:', data.total);
    } else {
      console.error('Error:', data.error);
    }
  } catch (error) {
    console.error('Error de conexión:', error);
  }
}

// Obtener docentes
async function obtenerDocentes() {
  try {
    const response = await fetch('/api/usuarios/docentes?apitoken=sga_api_token_2024');
    const data = await response.json();
    
    if (data.success) {
      console.log('Docentes:', data.data);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

---

## Notas Técnicas

1. **Joins implementados:**
   - **Alumnos**: `alumnos` → `Escuela` → `Facultad`
   - **Docentes**: `Trabajador` → `DepartamentoAcademico` → `Facultad`

2. **Filtros disponibles:**
   - Solo el endpoint de alumnos tiene filtro por estado activo
   - Los docentes siempre muestran solo usuarios activos
   - Los usuarios administrativos no tienen filtro de estado

3. **Campos con trim:**
   - Todos los campos de texto se procesan con `trim()` para eliminar espacios en blanco

4. **Formato de respuesta:**
   - Todas las respuestas incluyen `success`, `data` y `total`
   - El endpoint de alumnos incluye información de filtros aplicados

---

## Configuración del Token

El token de autenticación se puede configurar mediante variable de entorno:
- **Variable**: `API_TOKEN_USERS`
- **Valor por defecto**: `sga_api_token_2024`

Para cambiar el token, actualiza la variable de entorno en tu archivo `.env`:
```
API_TOKEN_USERS=tu_nuevo_token_seguro
```
