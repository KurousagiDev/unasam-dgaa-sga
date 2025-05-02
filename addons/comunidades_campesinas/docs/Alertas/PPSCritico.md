# 📄 Reporte: Estudiantes con PPA Crítico (R01)

## 🧭 Ubicación en el sistema
**Módulo:** Alertas y Riesgos Académicos  
**Ruta:** `/comunidades-campesinas/alertas/ppa-critico`

---

## 🎯 Descripción

Este reporte identifica a los alumnos de comunidades campesinas cuyo Promedio Ponderado Académico (PPA) es inferior a 11. El objetivo es facilitar la detección temprana de riesgo académico a nivel institucional.

Se prioriza una visualización clara por escuela y cohorte.

---

## 🧩 Criterios de alerta

- **PPA Crítico:** Se considera en riesgo a cualquier alumno con PPA < 11.
- **El PPA se calcula ponderando las notas por el número de créditos de cada curso:**

\[
PPA = \frac{\sum (\text{nota} \times \text{créditos})}{\sum (\text{créditos})}
\]

---

## 📊 Fuentes de datos

- `sga.estudiante_comunidad`
- `Alumno`
- `Rendimiento`
- `Curso`
- `Escuela`

---

## 🧾 Estructura esperada de `$agrupado`

```php
$agrupado = [
    (object)[
        'escuela' => 'Ingeniería de Sistemas',
        'cohorte' => '2023-1',
        'cantidad' => 7
    ],
    ...
];
```

## 🧾 Estructura esperada de `$alumnos`

```php
$alumnos = [
    (object)[
        'codigo' => '20230123',
        'nombre' => 'JUAN PEREZ ALVAREZ',
        'escuela' => 'Ingeniería Ambiental',
        'cohorte' => '2023-1',
        'ppa' => 10.45
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `ppa-critico.blade.php`
- Visualización: Chart.js
- Tabla detallada: DataTables con exportación
- Controlador: `ReportesEscuelasController@alertaPpaCritico`
- Mini dashboard muestra total de alertados, escuela más crítica y cohorte más afectada

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/alertas/ppa-critico.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`