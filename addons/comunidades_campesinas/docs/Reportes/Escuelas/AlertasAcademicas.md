# 📄 Reporte: Alertas Académicas por Escuela

## 🧭 Ubicación en el sistema
**Módulo:** Comunidades Campesinas  
**Ruta:** `/comunidades-campesinas/escuelas/alertas-academicas`

---

## 🎯 Descripción

Este reporte permite identificar a los alumnos de comunidades campesinas que presentan condiciones de riesgo académico, agrupados por escuela profesional y cohorte. Su propósito es facilitar acciones de intervención temprana por parte de la institución.

---

## 🧩 Tipos de Alertas Detectadas

- **PPA Bajo:** Promedio ponderado académico menor a 11.
- **Sin Matrícula:** El alumno no figura con registros de rendimiento en el semestre actual.
- **Créditos Bajos:** El total de créditos acumulados por el alumno es menor a 50.

Estas condiciones se aplican individualmente, y un alumno puede estar incluido en más de una categoría de alerta.

---

## 📊 Fuentes de datos

- `sga.estudiante_comunidad`
- `Alumno`
- `Rendimiento`
- `Curso`
- `Escuela`

---

## 🧾 Estructura esperada de `$datos`

```php
$datos = [
    (object)[
        'escuela' => 'Ingeniería de Sistemas',
        'cohorte' => '2023-1',
        'ppa_bajo' => 6,
        'sin_matricula' => 4,
        'creditos_bajos' => 9,
        'total' => 13
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `alertas-academicas.blade.php`
- Gráfico: Chart.js (barras horizontales apiladas)
- Tabla: DataTables 1.13.6 con exportación
- Controlador: `ReportesEscuelasController@alertasAcademicas`
- Filtros disponibles: cohorte (semestre)

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/escuelas/alertas-academicas.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`