# 📄 Reporte: Estudiantes con Bajo Avance de Créditos (R03)

## 🧭 Ubicación en el sistema
**Módulo:** Alertas y Riesgos Académicos  
**Ruta:** `/comunidades-campesinas/alertas/bajo-avance`

---

## 🎯 Descripción

Este reporte identifica a los alumnos que han aprobado una cantidad de créditos significativamente menor a la esperada desde su cohorte de ingreso, lo cual representa un riesgo de retraso académico.

---

## 🧩 Criterios de alerta

- Se espera que un alumno haya aprobado al menos **el 80% de los créditos posibles** desde su cohorte hasta el semestre actual.
- Los créditos posibles se estiman multiplicando la cantidad de ciclos transcurridos por un promedio estándar de **20 créditos por ciclo**.
- Solo se contabilizan cursos con nota >= 11 (aprobados).

---

## 📊 Fuentes de datos

- `sga.estudiante_comunidad`
- `Alumno`
- `Rendimiento`
- `Curso`
- `Escuela`
- `Semestre`

---

## 🧾 Estructura esperada de `$agrupado`

```php
$agrupado = [
    (object)[
        'escuela' => 'Ingeniería Ambiental',
        'cantidad' => 10
    ],
    ...
];
```

## 🧾 Estructura esperada de `$alumnosEnRiesgo`

```php
$alumnosEnRiesgo = [
    (object)[
        'codigo' => '20210456',
        'nombre' => 'ANA POMA CARRILLO',
        'escuela' => 'Ingeniería Ambiental',
        'cohorte' => '2021-1',
        'creditos_aprobados' => 48,
        'creditos_esperados' => 80,
        'avance' => '60.0%'
    ],
    ...
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `bajo-avance.blade.php`
- Visualización: Chart.js (barras horizontales)
- Tabla detallada: DataTables con exportación
- Controlador: `ReportesEscuelasController@alertaBajoAvance`
- Criterio configurable: 80% de avance esperado

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/alertas/bajo-avance.blade.php`
- `ComunidadesCampesinas\Http\Controllers\ReportesEscuelasController`