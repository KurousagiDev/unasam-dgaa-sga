# 📄 Ficha Consolidada del Alumno

## 🧭 Ubicación en el sistema
**Módulo:** Seguimiento Individual  
**Ruta:** `/comunidades-campesinas/alumno/{id}`

---

## 🎯 Descripción

Esta ficha muestra el historial académico completo del alumno ingresante por comunidad campesina, incluyendo su cohorte, comunidad de origen, desempeño por semestre y alertas académicas activas.

---

## 🧩 Secciones Incluidas

1. **Datos personales**
   - Código, nombre, cohorte, escuela profesional, comunidad de origen

2. **Historial académico**
   - Tabla por semestre: promedio y créditos
   - Gráficos de línea (PPA por semestre) y barras (créditos)

3. **Alertas activas**
   - Basadas en los criterios de R01–R04, con íconos e identificación textual

---

## 📊 Fuentes de datos

- `Alumno`
- `sga.estudiante_comunidad`
- `Rendimiento`
- `Curso`
- `Escuela`
- `Semestre`

---

## 🧾 Estructura de `$alumno`

```php
$alumno = (object)[
    'id' => 1002,
    'codigo' => '20200123',
    'nombre' => 'JUANA VELÁSQUEZ HUAMÁN',
    'cohorte' => '2020-1',
    'escuela' => 'Ingeniería Ambiental',
    'comunidad' => 'Llupa'
];
```

## 🧾 Estructura de `$historial`

```php
$historial = [
    (object)[
        'Semestre' => '2020-1',
        'promedio' => 13.2,
        'creditos' => 20
    ],
    ...
];
```

## 🧾 Estructura de `$alertas`

```php
$alertas = [
    'PPA crítico (R01)',
    'Sin matrícula actual (R02)',
    'Avance bajo (R03)'
];
```

---

## 📦 Consideraciones técnicas

- Vista Blade: `ficha.blade.php`
- Gráficos: Chart.js (línea + barras)
- Estilo: Bootstrap 5 + iconografía `pli-[icono]`
- Controlador: `AlumnoController@ficha`

---

## 📁 Archivos involucrados

- `resources/views/vendor/comunidades-campesinas/app/alumnos/ficha.blade.php`
- `ComunidadesCampesinas\Http\Controllers\AlumnoController`