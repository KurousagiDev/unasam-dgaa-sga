# Implementación: Módulos Medicina Humana

Documento de registro de acciones, cambios, SQL y referencias utilizadas en la implementación de los módulos de **programación de carga**, **horarios** y **notas** para la Escuela de Medicina Humana.

---

## Índice

1. [Marcar cursos (múltiples docentes por semestre)](#1-marcar-cursos-múltiples-docentes-por-semestre)
2. [Horarios](#2-horarios) *(pendiente)*
3. [Notas](#3-notas) *(pendiente)*

---

## 1. Marcar cursos (múltiples docentes por semestre)

**Objetivo:** Marcar los cursos que pueden tener múltiples docentes en un semestre.

### 1.1 Controlador

- **Clase:** `App\Http\Controllers\Web\Medicina\MarcarCursosController`
- **Archivo:** `app/Http/Controllers/Web/Medicina/MarcarCursosController.php`
- **Trait:** `App\Traits\AsignaVariables` (semestres, departamentos).

**Métodos:**

| Método     | Descripción |
|------------|-------------|
| `index()`  | Lista cursos por departamento académico y semestre. Obtiene departamentos del usuario, semestres vía `listarSemestres()` e `inicializarSemestre()`, y cursos de `Curso` (select incluye `Curso.id`, `Curso`, `Nombre`, `Ciclo`, `NumeroCreditos`, `Escuela`, `Curricula`, `nombre_escuela`) con join a Escuela, Ciclo y Curricula (activas). Consulta en `CursoMultipleSemestre` los `curso_id` marcados para el semestre actual, ordena la lista poniendo primero los cursos seleccionados y luego el resto. Envía a la vista: `cursos`, `departamentos`, `departamento`, `semestres`, `semestre`, `curso_ids_seleccionados`. |
| `toggle()` | Marca o desmarca un curso como “múltiples docentes” en el semestre. Recibe `curso_id` (required|integer) y usa `semestre` de la request. Si ya existe registro en `CursoMultipleSemestre` para ese semestre y curso, lo elimina y responde `{ "selected": false }`. Si no existe, crea el registro y responde `{ "selected": true }`. |

**Dependencias:**

- `App\Curso`, `App\Curricula`
- `App\Models\Sga\CursoMultipleSemestre`
- `App\Traits\AsignaVariables`: `listarSemestres()`, `inicializarSemestre()`
- Vista: `medicina.cursos.index`

### 1.2 Rutas

```php
Route::get('medicina/marcar-cursos', 'Web\Medicina\MarcarCursosController@index');
Route::post('medicina/marcar-cursos/toggle', 'Web\Medicina\MarcarCursosController@toggle')->name('medicina.cursos.toggle');
```

| Método | URL | Descripción |
|--------|-----|-------------|
| GET    | `/medicina/marcar-cursos` | Listado de cursos; query: `departamento`, `semestre` (opcionales). |
| POST   | `/medicina/marcar-cursos/toggle` | Toggle marca “múltiples docentes”; body: `curso_id` (int). |

### 1.3 Vista

- **Blade:** `resources/views/medicina/cursos/index.blade.php`
- **Layout:** `layouts.nifty4.app`
- **Variables:** `cursos`, `departamentos`, `departamento`, `semestres`, `semestre`, `curso_ids_seleccionados`
- **Contenido:** Filtros por departamento académico y semestre (envío por GET), filtros en cliente por escuela y búsqueda (Vue 3). Tabla de cursos: código, nombre, escuela, ciclo, créditos, currícula; uso de `curso_ids_seleccionados` para marcar/desmarcar vía toggle (POST a `medicina.cursos.toggle`).

### 1.4 Base de datos – Tabla para cursos con múltiples docentes

Tabla para registrar qué cursos admiten múltiples docentes en un semestre:

```sql
CREATE TABLE cursos_multiples_semestre (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,

    semestre_id VARCHAR(10) NOT NULL,
    curso_id INT NOT NULL,

    created_at DATETIME2 NULL,
    updated_at DATETIME2 NULL,

    CONSTRAINT UQ_cursos_multiples_semestre UNIQUE (semestre_id, curso_id)
);
```

**Notas:**

- `semestre_id`: identificador del semestre (ej. `2025-1`).
- `curso_id`: identificador del curso (relación con tabla de cursos, `Curso.id`).
- La restricción única evita duplicados (semestre, curso).

### 1.5 Modelo Eloquent

- **Clase:** `App\Models\Sga\CursoMultipleSemestre`
- **Archivo:** `app/Models/Sga/CursoMultipleSemestre.php`
- **Conexión:** `sqlsrv`
- **Tabla:** `sga.cursos_multiples_semestre`
- **Fillable:** `semestre_id`, `curso_id`
- **Casts:** `curso_id` → integer
- **Relaciones:** `semestre()` → `belongsTo(Semestre::class, 'semestre_id', 'Semestre')`; `curso()` → `belongsTo(Curso::class, 'curso_id', 'id')`; `secciones()` → `hasMany(CursoMultipleSemestreSeccion::class, 'cursos_multiples_semestre_id', 'id')`

### 1.6 Base de datos – Tablas secciones y grupos

**Tabla `sga.cursos_multiples_semestre_secciones`** – Secciones de un curso múltiple en el semestre (ej. "A", "001"), cada una con un docente:

```sql
CREATE TABLE sga.cursos_multiples_semestre_secciones (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,

    cursos_multiples_semestre_id BIGINT NOT NULL,
    codigo VARCHAR(20) NOT NULL,   -- ej: "A", "001", "SEC-01"
    docente_id INT NOT NULL,

    created_at DATETIME2 NULL,
    updated_at DATETIME2 NULL,

    CONSTRAINT FK_cmss_cms
        FOREIGN KEY (cursos_multiples_semestre_id)
        REFERENCES sga.cursos_multiples_semestre(id),

    CONSTRAINT UQ_cmss UNIQUE (cursos_multiples_semestre_id, codigo)
);
GO
```

**Tabla `sga.cursos_multiples_semestre_grupos`** – Grupos dentro de una sección (ej. "G1", "LAB-01"), cada uno con un docente:

```sql
CREATE TABLE sga.cursos_multiples_semestre_grupos (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,

    cursos_multiples_semestre_seccion_id BIGINT NOT NULL,
    codigo VARCHAR(20) NOT NULL,     -- ej: "G1", "LAB-01", "PRA-02"
    docente_id INT NOT NULL,

    created_at DATETIME2 NULL,
    updated_at DATETIME2 NULL,

    CONSTRAINT FK_cmsg_cmss
        FOREIGN KEY (cursos_multiples_semestre_seccion_id)
        REFERENCES sga.cursos_multiples_semestre_secciones(id),

    CONSTRAINT UQ_cmsg UNIQUE (cursos_multiples_semestre_seccion_id, codigo)
);
GO
```

**Notas:**

- `codigo` en secciones: ej. "A", "001", "SEC-01".
- `codigo` en grupos: ej. "G1", "LAB-01", "PRA-02".
- `docente_id`: identificador del docente (relación con tabla de trabajadores/docentes).
- Las restricciones únicas evitan duplicados (sección+código, grupo+código por sección).

### 1.7 Modelos Eloquent – Sección y Grupo

**CursoMultipleSemestreSeccion**

- **Clase:** `App\Models\Sga\CursoMultipleSemestreSeccion`
- **Archivo:** `app/Models/Sga/CursoMultipleSemestreSeccion.php`
- **Tabla:** `sga.cursos_multiples_semestre_secciones`
- **Fillable:** `cursos_multiples_semestre_id`, `codigo`, `docente_id`
- **Casts:** `cursos_multiples_semestre_id` → integer, `docente_id` → integer
- **Relaciones:** `cursoMultipleSemestre()` → `belongsTo(CursoMultipleSemestre)`, `docente()` → `belongsTo(Trabajador::class, 'docente_id', 'Trabajador')`, `grupos()` → `hasMany(CursoMultipleSemestreGrupo)`

**CursoMultipleSemestreGrupo**

- **Clase:** `App\Models\Sga\CursoMultipleSemestreGrupo`
- **Archivo:** `app/Models/Sga/CursoMultipleSemestreGrupo.php`
- **Tabla:** `sga.cursos_multiples_semestre_grupos`
- **Fillable:** `cursos_multiples_semestre_seccion_id`, `codigo`, `docente_id`
- **Casts:** `cursos_multiples_semestre_seccion_id` → integer, `docente_id` → integer
- **Relaciones:** `seccion()` → `belongsTo(CursoMultipleSemestreSeccion)`, `docente()` → `belongsTo(Trabajador::class, 'docente_id', 'Trabajador')`

---

## 2. Horarios

*(Por documentar: controladores, rutas, vistas, tablas y SQL.)*

---

## 3. Notas

*(Por documentar: controladores, rutas, vistas, tablas y SQL.)*

---

*Última actualización: 2025-02-25*
