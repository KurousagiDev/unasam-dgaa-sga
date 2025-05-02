# 📄 Reporte: Alumnos Ingresantes por Escuela

## 🧭 Ubicación en el sistema
**Módulo:** Comunidades Campesinas  
**Ruta:** `/comunidades-campesinas/escuelas/ingresantes`

---

## 🎯 Descripción

Este reporte permite visualizar la cantidad de alumnos ingresantes que pertenecen a comunidades campesinas, desagregados por cohorte y escuela profesional.

Se ofrecen dos modos:
- **Resumen general**: vista agregada por escuela.
- **Detalle por escuela**: lista detallada de alumnos con su comunidad.

---

## 🧩 Funcionalidades

- Filtro por **semestre (cohorte de ingreso)**
- Filtro por **escuela profesional** o vista **resumen**
- Tabla interactiva con:
  - Ordenamiento por columnas
  - Filtro/búsqueda en vivo
  - Exportación a Excel, PDF y copia
- Visualización gráfica tipo **barras horizontales** con **colores diferenciados**
- Texto contextual y breadcrumb de navegación

---

## 📊 Fuentes de datos

- Tabla `sga.estudiante_comunidad`
- Tabla `Alumno` (SGA)
- Tabla `Escuela` (SGA)
- Tabla `sga.comunidades_campesinas`

---

## 🧾 Estructura esperada de `$datos`

### ✔️ Modo `resumen`
Lista agrupada por escuela y cohorte:

```php
$datos = [
    (object)[
        'escuela' => 'Ingeniería de Sistemas',
        'semestre_ingreso' => '2024-1',
        'cantidad' => 12
    ],
    (object)[
        'escuela' => 'Contabilidad',
        'semestre_ingreso' => '2024-1',
        'cantidad' => 8
    ],
    ...
];
```

### ✔️ Modo `escuela`
Lista detallada de alumnos por escuela seleccionada:

```php
$datos = [
    (object)[
        'codigo' => '20240123',
        'nombre' => 'LUIS SANCHEZ FLORES',
        'comunidad' => 'Comunidad de Llupa',
        'semestre_ingreso' => '2024-1',
        'observaciones' => null
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- El gráfico usa **Chart.js** desde CDN
- La tabla usa **DataTables 1.13.6** con idioma español y exportación (`buttons`)
- Vista Blade con Bootstrap 5
- Controlador principal: `ReportesEscuelasController@ingresantes`
- Carga condicional según `$tipo == 'resumen'` o `'escuela'`

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/escuelas/ingresantes.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`