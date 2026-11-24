---
name: migrar-layout-nifty3
description: >-
  Migra vistas Blade legacy del SGA (layout.principal, Nifty 2, Bootstrap 3) al
  layout layouts.nifty3.app (Nifty 3, Bootstrap 5) asegurando compatibilidad con
  modo oscuro. Usar cuando el usuario pida migrar una vista a nifty3, actualizar
  un layout legacy o corregir colores planos que no se ven bien en modo oscuro.
---

# Migrar layout legacy a Nifty 3

Guía operativa para migrar vistas Blade del SGA desde `layout.principal` (Nifty 2 / Bootstrap 3) hacia `layouts.nifty3.app` (Nifty 3 / Bootstrap 5).

Para el detalle completo de equivalencias y ejemplos, consultar `docs/instrucciones/MIGRACION_LAYOUT_NIFTY3.md`.

## Reglas generales

- **No tocar la base de datos** ni modificar lógica de negocio del controlador salvo que se solicite explícitamente.
- **No migrar vistas de impresión PDF** (`PDF::loadView(...)`).
- Conservar exactamente todas las variables Blade, rutas, bucles y datos mostrados por la vista original.

## Flujo de migración

1. **Ubicar la vista** a partir de la ruta o controlador.
2. **Cambiar el layout base**:
   - Reemplazar `@extends('layout.principal')` por `@extends('layouts.nifty3.app')`.
   - Agregar `@section('pagetitle', '...')`.
3. **Actualizar `@section('title')`**:
   - Incluir `<nav aria-label="breadcrumb">` con `ol.breadcrumb.mb-0`.
   - Reemplazar `h1.page-header` por `<h1 class="page-title mb-0 mt-2">` y subtítulos por `<p class="lead mb-0">`.
4. **Migrar contenedores y componentes Bootstrap 3 → Bootstrap 5**:
   - `panel` / `panel-heading` / `panel-title` / `panel-body` → `card` / `card-header` / `card-title` / `card-body`.
   - `table-condensed` → `table-sm`, `text-bold` → `fw-bold`.
   - `label label-*` → `badge bg-*`, `btn-xs` → `btn-sm`, `btn-rounded` → `rounded-pill`.
   - `pull-left` / `pull-right` → `float-start` / `float-end` o utilidades flex.
   - `ml-*`/`mr-*`/`pl-*`/`pr-*` → `ms-*`/`me-*`/`ps-*`/`pe-*`.
   - `data-toggle`/`data-target`/`data-dismiss` → `data-bs-toggle`/`data-bs-target`/`data-bs-dismiss`.
5. **Asegurar compatibilidad con modo oscuro**:
   - Eliminar colores planos en cabeceras de tablas (`bg-gray-dark`, `bg-white`, estilos inline con colores fijos).
   - Usar `<thead class="table-light">` (el tema oscuro de Nifty 3 redefine `--bs-table-bg` automáticamente).
   - Usar variables CSS de Bootstrap (`var(--bs-border-color)`, `var(--bs-info)`, etc.) en estilos personalizados.
6. **Sanear HTML y scripts**:
   - Corregir etiquetas mal cerradas o sueltas (`<td>`, `</td>`, etc.).
   - Evitar recargar jQuery o Bootstrap en `@section('js')` (ya vienen incluidos en `layouts.nifty3.app`).

## Checklist de verificación

- [ ] Extiende `layouts.nifty3.app` con `pagetitle`, `title` y `content`.
- [ ] Sin clases legacy (`panel`, `table-condensed`, `label-*`, `bg-gray-dark`, `data-toggle`).
- [ ] Cabeceras de tabla con `<thead class="table-light">` y contraste correcto en modo claro y oscuro.
- [ ] Tablas anchas dentro de `<div class="table-responsive">`.
- [ ] Sin cambios innecesarios en controladores ni base de datos.
