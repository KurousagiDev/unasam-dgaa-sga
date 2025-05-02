# 📄 Reporte: Estudiantes con Pérdida de Cursos (R04)

## 🧭 Ubicación en el sistema
**Módulo:** Alertas y Riesgos Académicos  
**Ruta:** `/comunidades-campesinas/alertas/perdida-cursos`

---

## 🎯 Descripción

Este reporte identifica a los alumnos de comunidades campesinas que han desaprobado más del 50% de sus cursos en al menos un semestre académico. Este patrón de rendimiento puede indicar riesgo crítico de permanencia.

---

## 🧩 Criterios de alerta

- Se evalúan todos los semestres en los que el alumno tiene registros de rendimiento.
- Se calcula el porcentaje de cursos desaprobados (`Promedio < 11`) respecto al total de cursos matriculados en cada semestre.
- Si en al menos un semestre el alumno tiene una tasa de reprobación ≥ 50%, se activa la alerta.

---

## 📊 Fuentes de datos

- `sga.estudiante_comunidad`
- `Alumno`
- `Rendimiento`
- `Escuela`

---

## 🧾 Estructura esperada de `$agrupado`

```php
$agrupado = [
    (object)[
        'escuela' => 'Contabilidad',
        'cantidad' => 5
    ],
    ...
];
```

## 🧾 Estructura esperada de `$riesgo`

```php
$riesgo = [
    (object)[
        'codigo' => '20220789',
        'nombre' => 'CARLOS QUISPE CHAVEZ',
        'escuela' => 'Contabilidad',
        'cohorte' => '2022-1',
        'semestre' => '2023-1',
        'total_cursos' => 6,
        'reprobados' => 4,
        'porcentaje' => '66.7%'
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `perdida-cursos.blade.php`
- Visualización: Chart.js (barras horizontales)
- Tabla detallada: DataTables con exportación
- Controlador: `ReportesEscuelasController@perdidaCursos`
- Basta con un solo semestre con ≥50% de cursos desaprobados para activar la alerta

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/alertas/perdida-cursos.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`