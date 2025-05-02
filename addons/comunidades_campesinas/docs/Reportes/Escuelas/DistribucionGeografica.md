# 📄 Reporte: Distribución Geográfica de Alumnos por Comunidad

## 🧭 Ubicación en el sistema
**Módulo:** Comunidades Campesinas  
**Ruta:** `/comunidades-campesinas/escuelas/distribucion-geografica`

---

## 🎯 Descripción

Este reporte muestra de qué comunidades campesinas provienen los alumnos ingresantes por cohorte, ya sea de forma consolidada (todas las escuelas) o filtrando por una escuela profesional específica.

---

## 🧩 Funcionalidades

- Filtro por **semestre (cohorte)**
- Filtro por **escuela profesional**
- Tabla interactiva de comunidades campesinas
- Visualización con **gráfico de barras horizontales**
- Exportación de datos (Excel, PDF, Copiar)
- Altura del gráfico dinámica según número de comunidades

---

## 📊 Fuentes de datos

- Tabla `sga.estudiante_comunidad`
- Tabla `Alumno` (SGA)
- Tabla `Escuela` (SGA)
- Tabla `sga.comunidades_campesinas`

---

## 🧾 Estructura esperada de `$datos`

Lista de comunidades y cantidad de alumnos vinculados por cohorte y escuela:

```php
$datos = [
    (object)[
        'comunidad' => 'Comunidad de Vicos',
        'cantidad' => 7
    ],
    (object)[
        'comunidad' => 'Comunidad de Llupa',
        'cantidad' => 12
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `distribucion-geografica.blade.php`
- Framework visual: **Bootstrap 5**
- Visualización: **Chart.js** desde CDN
- Tabla: **DataTables 1.13.6** con exportación
- Controlador: `ReportesEscuelasController@distribucionGeografica`
- Gráfico visible en ambos modos (resumen y escuela)
- Altura del canvas ajustada con: `height="{{ $datos->count() }}00"`

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/escuelas/distribucion-geografica.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`