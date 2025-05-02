# 📄 Reporte: Rendimiento Académico Promedio por Ciclo

## 🧭 Ubicación en el sistema
**Módulo:** Comunidades Campesinas  
**Ruta:** `/comunidades-campesinas/escuelas/rendimiento-promedio`

---

## 🎯 Descripción

Este reporte presenta el promedio ponderado académico (PPA) de los alumnos ingresantes por comunidades campesinas, agrupado por escuela profesional y ciclo académico, en una cohorte seleccionada.

---

## 🧩 Funcionalidades

- Filtro por **semestre (cohorte)**
- Tabla de PPA promedio por escuela y ciclo
- Gráfico de evolución por ciclo (líneas por escuela)
- Exportación de la tabla (Excel, PDF, Copiar)

---

## 📊 Fuentes de datos

- Tabla `sga.estudiante_comunidad`
- Tabla `Alumno`
- Tabla `Rendimiento`
- Tabla `Curso`
- Tabla `Ciclo`
- Tabla `Escuela`

---

## 🧾 Estructura esperada de `$datos`

```php
$datos = [
    (object)[
        'escuela' => 'Ingeniería de Sistemas',
        'cohorte' => '2023-1',
        'ciclo' => 1,
        'ppa_promedio' => 13.42,
        'cantidad_alumnos' => 18
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `rendimiento-promedio.blade.php`
- Framework visual: Bootstrap 5
- Visualización: Chart.js (líneas)
- Tabla: DataTables 1.13.6
- Controlador: `ReportesEscuelasController@rendimientoPromedio`
- Gráfico de líneas dinámico por escuela

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/escuelas/rendimiento-promedio.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`