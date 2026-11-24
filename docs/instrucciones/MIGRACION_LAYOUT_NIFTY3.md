# Migración de vistas legacy al layout Nifty 3

Guía práctica para actualizar vistas del SGA que usan layouts legacy (por ejemplo `layout.principal`, basado en Nifty 2 / Bootstrap 3) al layout actual `layouts.nifty3.app` (Nifty 3 / Bootstrap 5 con soporte de temas y modo oscuro).

---

## Contexto

| Aspecto | Layout legacy (`layout.principal`) | Layout actual (`layouts.nifty3.app`) |
|---------|------------------------------------|--------------------------------------|
| **Archivo** | `resources/views/layout/principal.blade.php` | `resources/views/layouts/nifty3/app.blade.php` |
| **Framework CSS** | Bootstrap 3 + Nifty 2 | Bootstrap 5 + Nifty 3 |
| **Modo oscuro** | No soportado | Dinámico según `user()->tema_aplicado` |
| **Librerías JS base** | jQuery + Bootstrap 3 JS | Bootstrap 5 Bundle, Nifty 3 JS, SweetAlert2, Vue 3, Axios, jQuery 3.5 |

---

## Secciones Blade de `layouts.nifty3.app`

```blade
@extends('layouts.nifty3.app')

@section('pagetitle', 'Título de la pestaña')

@section('breadcrumb')
    {{-- Opcional: si no se coloca dentro de @section('title') --}}
@endsection

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Módulo</a></li>
            <li class="breadcrumb-item active" aria-current="page">Vista actual</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Título principal</h1>
    <p class="lead mb-0">Subtítulo o descripción breve.</p>
@endsection

@section('content')
    {{-- Contenido principal --}}
@endsection

@section('css')
    {{-- Estilos específicos de la vista --}}
@endsection

@section('js')
    {{-- Scripts específicos de la vista --}}
@endsection
```

---

## Pasos para migrar una vista

### 1. Cambiar la herencia del layout

Reemplazar:

```blade
@extends('layout.principal')
```

por:

```blade
@extends('layouts.nifty3.app')
@section('pagetitle', 'Título descriptivo de la página')
```

### 2. Actualizar la sección `@section('title')`

En el layout legacy se solía usar `<h1 class="page-header text-overflow">`. En Nifty 3 usar `page-title`, `lead` y un `breadcrumb`:

```blade
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Alumno</a></li>
            <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ encode($alumno->NombreCompleto) }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sección</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Título de la página</h1>
    <p class="lead mb-0">Información complementaria</p>
@endsection
```

Si la cabecera incluye botones de acción a la derecha, envolver en `<div class="d-md-flex">` con `me-auto` a la izquierda y `align-self-center` a la derecha.

### 3. Reemplazar `panel` por `card`

Bootstrap 5 eliminó el componente `.panel`.

```blade
{{-- Antes (Bootstrap 3 / Nifty 2) --}}
<div class="panel panel-bordered-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Título</h3>
    </div>
    <div class="panel-body">
        ...
    </div>
</div>

{{-- Después (Bootstrap 5 / Nifty 3) --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Título</h5>
    </div>
    <div class="card-body">
        ...
    </div>
</div>
```

### 4. Migrar tablas y eliminar colores planos en cabeceras

En vistas legacy es común encontrar clases como `bg-gray-dark`, `bg-dark`, `bg-gray` o estilos inline (`background-color: #...; color: #...`) en `<th>` o `<thead>`. En modo oscuro estos colores planos rompen el contraste.

Usar `<thead class="table-light">`, ya que el esquema oscuro de Nifty 3 (`/vendor/nifty3/css/color-schemes/dark/bootstrap.css`) redefine `--bs-table-bg` para `.table-light` automáticamente.

```blade
<div class="table-responsive">
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
            <tr>
                <th class="text-center">Columna 1</th>
                <th class="text-center">Columna 2</th>
            </tr>
        </thead>
        <tbody>
            ...
        </tbody>
    </table>
</div>
```

### 5. Equivalencias frecuentes de Bootstrap 3 → Bootstrap 5

| Legacy (Bootstrap 3 / Nifty 2) | Actual (Bootstrap 5 / Nifty 3) |
|-------------------------------|--------------------------------|
| `panel`, `panel-heading`, `panel-title`, `panel-body` | `card`, `card-header`, `card-title`, `card-body` |
| `table-condensed` | `table-sm` |
| `label label-mint`, `label label-info` | `badge bg-info` o `badge bg-success` |
| `label label-danger` | `badge bg-danger` |
| `btn-xs` | `btn-sm` |
| `btn-rounded` | `rounded-pill` |
| `text-bold` | `fw-bold` |
| `pull-left` / `pull-right` | `float-start` / `float-end` (o flex: `d-flex justify-content-between`) |
| `ml-*` / `mr-*` / `pl-*` / `pr-*` | `ms-*` / `me-*` / `ps-*` / `pe-*` |
| `col-xs-*` | `col-*` |
| `form-group` | `mb-3` |
| `control-label` | `form-label` |
| `help-block` | `form-text` |
| `input-group-addon` | `input-group-text` |
| `close` (`&times;`) | `btn-close` |
| `data-toggle="..."` / `data-target="..."` / `data-dismiss="..."` | `data-bs-toggle="..."` / `data-bs-target="..."` / `data-bs-dismiss="..."` |
| `hidden-xs` / `visible-md` | `d-none d-sm-block` / utilidades `d-*` |

### 6. Revisar scripts y estilos inline

- `layouts.nifty3.app` ya carga **Bootstrap 5**, **Nifty 3**, **SweetAlert2**, **Vue 3**, **Axios** y **jQuery 3.5** (en ese orden, antes de `@yield('js')`). Evitar duplicar cargas de jQuery o Bootstrap en `@section('js')`.
- Los tooltips con `data-bs-toggle="tooltip"` se inicializan automáticamente desde el layout.
- Si la vista usa modales, tabs o dropdowns, actualizar los atributos `data-*` a `data-bs-*`.

---

## Consideraciones de modo oscuro

1. **No usar colores planos hardcodeados** en fondos o textos (`bg-white`, `bg-gray-dark`, `style="background: #f5f5f5"`, `style="color: #333"`).
2. **Preferir clases y variables del tema:**
   - Cabeceras de tabla: `<thead class="table-light">`.
   - Bordes destacados: `var(--bs-border-color)`, `var(--bs-primary)`, `var(--bs-info)`, etc.
   - Textos secundarios: `text-muted` o `text-body`.
3. **Aprovechar el saneamiento HTML:** al migrar, corregir etiquetas mal cerradas o anidadas incorrectamente (por ejemplo `<td>` sueltos fuera de `<tr>` o cierres duplicados `</td>`), que en Bootstrap 5 suelen romper el layout flex/grid.
4. **No tocar vistas de impresión PDF:** las vistas usadas por `PDF::loadView(...)` (ver `docs/instrucciones/GENERACION_PDF.md`) no deben migrar a `layouts.nifty3.app`.

---

## Checklist de verificación

- [ ] La vista extiende `layouts.nifty3.app` y define `@section('pagetitle')`, `@section('title')` y `@section('content')`.
- [ ] No quedan clases legacy (`panel`, `table-condensed`, `label-*`, `bg-gray-dark`, `pull-*`, `data-toggle`).
- [ ] Todas las tablas se ven con buen contraste en **modo claro** y **modo oscuro**.
- [ ] Las tablas anchas están envueltas en `<div class="table-responsive">`.
- [ ] Modales, tabs, tooltips y formularios funcionan sin errores en la consola del navegador.
- [ ] No se requiere ningún cambio en base de datos ni en la lógica de negocio del controlador (salvo que la vista necesite datos nuevos explícitamente).
