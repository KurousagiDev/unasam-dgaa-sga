# 📄 Reporte: Estudiantes con Ciclos sin Matrícula (R02)

## 🧭 Ubicación en el sistema
**Módulo:** Alertas y Riesgos Académicos  
**Ruta:** `/comunidades-campesinas/alertas/sin-matricula`

---

## 🎯 Descripción

Este reporte identifica a los alumnos de comunidades campesinas que no se matricularon en uno o más ciclos desde su cohorte de ingreso hasta el semestre actual. La omisión de ciclos puede ser una señal de abandono académico parcial o riesgo de deserción.

---

## 🧩 Criterios de alerta

- Un alumno está en alerta si **no tiene registros de rendimiento en uno o más semestres esperados**.
- Los semestres esperados se construyen desde el valor de `cohorte` hasta el semestre actual (`config('settings.semestre')`).
- La verificación se hace contrastando con los valores reales de la tabla `Semestre`.

---

## 📊 Fuentes de datos

- `sga.estudiante_comunidad`
- `Alumno`
- `Rendimiento`
- `Escuela`
- `Semestre` (para cronología académica)

---

## 🧾 Estructura esperada de `$agrupado`

```php
$agrupado = [
    (object)[
        'escuela' => 'Ingeniería de Sistemas',
        'cantidad' => 14
    ],
    ...
];
```

## 🧾 Estructura esperada de `$alumnosConFaltantes`

```php
$alumnosConFaltantes = [
    (object)[
        'codigo' => '20200123',
        'nombre' => 'MARIA VILLANUEVA',
        'escuela' => 'Contabilidad',
        'cohorte' => '2020-1',
        'faltantes' => ['2021-1', '2021-2'],
        'total' => 2
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `sin-matricula.blade.php`
- Visualización: Chart.js (barras horizontales)
- Tabla detallada: DataTables
- Controlador: `ReportesEscuelasController@alertaSinMatricula`
- Se usa `Semestre` como eje temporal cronológico

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/alertas/sin-matricula.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`