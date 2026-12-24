# Generación de PDFs en el SGA

Guía para crear reportes PDF siguiendo las convenciones del proyecto.

---

## Stack

| Componente | Uso en el SGA |
|------------|----------------|
| **barryvdh/laravel-snappy** | Paquete principal |
| **wkhtmltopdf** | Motor que convierte HTML a PDF |
| **Facade `PDF`** | Alias configurado en `config/app.php` |

```php
// config/app.php
Barryvdh\Snappy\ServiceProvider::class,
'PDF' => Barryvdh\Snappy\Facades\SnappyPdf::class,
```

En los controladores se importa así:

```php
use PDF;
```

> **Nota:** Existe configuración legacy de DomPDF en `config/dompdf.php`, pero el alias `PDF` del proyecto apunta a **Snappy**, no a DomPDF.

---

## Flujo general

```mermaid
flowchart LR
    A[Formulario web] --> B[Controlador]
    B --> C[Consulta datos]
    C --> D[Vista Blade print]
    D --> E["PDF::loadView()"]
    E --> F["stream() o download()"]
```

1. **Formulario** — pantalla con filtros (GET o POST).
2. **Controlador** — valida entrada, arma los datos y llama a `PDF::loadView()`.
3. **Vista Blade** — HTML pensado para impresión (no usa `layouts.nifty3.app`).
4. **Salida** — `stream()` abre en el navegador; `download()` fuerza descarga.

---

## Estructura de archivos recomendada

```
app/Http/Controllers/.../MiReporteController.php
resources/views/.../reporte/index.blade.php    ← formulario (nifty3)
resources/views/.../reporte/pdf.blade.php      ← plantilla PDF
routes/web/....php                             ← rutas web
```

### Rutas típicas

```php
Route::get('modulo/reporte', 'Web\...\MiReporteController@index')
    ->name('modulo.reporte.index');
Route::post('modulo/reporte', 'Web\...\MiReporteController@pdf')
    ->name('modulo.reporte.pdf');
```

El formulario suele enviarse con `target="_blank"` para abrir el PDF en otra pestaña:

```html
<form action="{{ route('modulo.reporte.pdf') }}" method="POST" target="_blank">
    {{ csrf_field() }}
    ...
    <button type="submit">Generar PDF</button>
</form>
```

---

## Layout de impresión

Todas las vistas PDF deben extender `print.layout`:

```blade
@extends('print.layout')

@section('title', 'Título del reporte')

@section('content')
    <div class="container">
        @include('auth._header')
        ...
    </div>
@endsection

@section('css')
    <style>
        .pad-hor { padding: 0 5px !important; }
    </style>
@endsection
```

### `resources/views/print/layout.blade.php`

- Carga Bootstrap y estilos desde `public_path()` (rutas absolutas del servidor, necesarias para wkhtmltopdf).
- Fuente por defecto: `DejaVu Sans`.
- Evita cortes feos en filas de tabla con `page-break-inside: avoid`.

### Encabezado institucional

Incluir en cada reporte:

```blade
@include('auth._header')
```

Usa logos desde `public/images/` vía `public_path()`.

---

## Controlador: patrón mínimo

```php
<?php

namespace App\Http\Controllers\Web\Maestros;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF;

class MiReporteController extends Controller
{
    public function index(Request $request)
    {
        // Filtros, listas para el formulario
        return view('pages.mi_modulo.reporte.index', compact('semestres'));
    }

    public function pdf(Request $request)
    {
        $this->validate($request, [
            'semestre' => 'required',
        ]);

        $datos = $this->obtenerDatos($request);

        return PDF::loadView('pages.mi_modulo.reporte.pdf', [
            'titulo' => 'Mi reporte',
            'filas' => $datos,
            'semestre' => $request->get('semestre'),
        ])->stream('Mi reporte - ' . $request->get('semestre') . '.pdf');
    }
}
```

### Métodos de salida

| Método | Comportamiento |
|--------|----------------|
| `->stream('nombre.pdf')` | Muestra el PDF en el navegador (más usado) |
| `->download('nombre.pdf')` | Descarga directa |

### Opciones de página

```php
PDF::loadView('vista', $data)
    ->setPaper('a4')              // a3, a4, letter, etc.
    ->setOrientation('landscape') // portrait (default) o landscape
    ->setOption('footer-center', 'Página [page]')
    ->stream('reporte.pdf');
```

Ejemplos en el proyecto:
- `ReporteDocenteController` — horarios y carga docente.
- `Web\Escuela\ImprimirPreactasController` — orientación horizontal.
- `PlanCurricularController` — pie de página con número de página.

---

## Gráficos

Para barras de notas, preferir HTML/CSS. Si hace falta una librería JS, seguir [GRAFICOS_PDF.md](GRAFICOS_PDF.md): wkhtmltopdf 0.12.4 no ejecuta Chart.js 4 y Chart.js 2 necesita polyfills y un contenedor con tamaño fijo.

---

## Vista PDF: buenas prácticas

### Tablas

Usar clases Bootstrap 3 (`table`, `table-bordered`, `table-condensed`) y grid `col-xs-*`:

```blade
<table class="table table-bordered table-condensed" width="100%">
    <thead>
        <tr style="page-break-inside: avoid">
            <th class="text-center">CÓDIGO</th>
            <th>DESCRIPCIÓN</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($filas as $fila)
            <tr>
                <td class="pad-hor text-center">{{ $fila[0] }}</td>
                <td class="pad-hor">{{ $fila[1] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
```

Referencia de estilo: `resources/views/app/alumno/reportes/rci/show.blade.php`.

### Saltos de página

Entre secciones (por escuela, por alumno, etc.):

```blade
@if ($index > 0)
    <div style="page-break-before: always;"></div>
@endif
```

### Imágenes y CSS

- Siempre `public_path()` para assets locales:

```blade
<img src="{{ public_path() . '/images/logo_frase_md.png' }}" width="250">
```

- CSS embebido en `@section('css')` o inline.
- Evitar URLs externas si el servidor no tiene acceso a internet.

### Metadatos del reporte

Incluir fecha y usuario que genera:

```blade
<div class="text-right">
    {{ Carbon::now() }}
    <br>
    {{ user()->getId() }}
</div>
```

### Laravel 5.2 en vistas PDF

- Usar `<?php ?>` en lugar de `@php` si hace falta lógica PHP.
- Preferir preparar datos en el controlador y pasar arrays/objetos listos a la vista.
- No usar directivas de Vue ni scripts interactivos; el PDF es HTML estático.

---

## Ejemplo completo: reporte de ambientes

Implementación de referencia reciente en el módulo de ambientes.

| Pieza | Ubicación |
|-------|-----------|
| Controlador | `app/Http/Controllers/Web/Maestros/AmbienteAsignacionReporteController.php` |
| Formulario | `resources/views/pages/ambientes/reporte/index.blade.php` |
| PDF | `resources/views/pages/ambientes/reporte/pdf.blade.php` |
| Rutas | `routes/web/administradores.php` (`ambientes.reporte.index`, `ambientes.reporte.pdf`) |

### Generación en el controlador

```php
return PDF::loadView('pages.ambientes.reporte.pdf', [
    'secciones' => $secciones,
    'tituloReporte' => $tituloReporte,
    'semestre' => $semestreObj,
    'tipoHorario' => $tipoHorarioObj,
    'modo' => $modo,
])->stream($nombreArchivo);
```

### Dos modos en un solo PDF

El controlador arma un arreglo `$secciones`; la vista itera y aplica salto de página entre bloques. Cada sección tiene `titulo`, `subtitulo` y `filas`.

---

## Otros ejemplos en el código

| Reporte | Controlador | Vista PDF |
|---------|-------------|-----------|
| RCI en bloque | `Reportes\RciController@printRci` | `report.admin.rci.print` |
| Ficha de matrícula | `Web\Alumno\MatriculaController` | `app.alumno.matricula.show` |
| Horario docente | `ReporteDocenteController@horario` | `pages.trabajador.horario.show` |
| Carga departamento | `Web\Departamento\CargaController` | `app.departamento.carga.print` |
| Padrón | `PadronController` | `report.padron.general` |

---

## Checklist para un nuevo PDF

- [ ] Formulario web con filtros y `csrf_field()`.
- [ ] Ruta POST (o GET si es solo consulta) protegida con el middleware adecuado (`auth:admin`, etc.).
- [ ] Validación de parámetros en el controlador.
- [ ] Vista que extiende `print.layout`.
- [ ] `@include('auth._header')` si corresponde encabezado institucional.
- [ ] Tablas con `table-bordered table-condensed` y anchos fijos en columnas numéricas.
- [ ] `public_path()` para imágenes y CSS locales.
- [ ] Nombre descriptivo en `stream('...pdf')`.
- [ ] Probar con datos vacíos (mensaje “sin resultados”).
- [ ] Probar salto de página si hay múltiples bloques.

---

## Problemas frecuentes

| Síntoma | Causa probable | Solución |
|---------|----------------|----------|
| PDF sin estilos | Rutas relativas a CSS/imágenes | Usar `public_path()` |
| Tablas cortadas | Fila muy alta o sin regla de salto | `page-break-inside: avoid` en `<tr>` |
| Logo no aparece | Ruta HTTP en lugar de filesystem | `public_path() . '/images/...'` |
| Error wkhtmltopdf | Binario no instalado o sin permisos | Verificar paquete `h4cc/wkhtmltopdf-amd64` en el servidor |
| Caracteres raros | Encoding | `print.layout` ya define UTF-8; usar entidades solo si es necesario |

---

## Resumen

1. El alias `PDF` usa **Snappy + wkhtmltopdf**.
2. Se genera HTML con Blade (`print.layout`) y se convierte con `PDF::loadView()->stream()`.
3. Separar **formulario** (nifty3) de **plantilla PDF** (print).
4. Preparar datos en el controlador; la vista solo presenta.
5. Usar `auth._header`, tablas Bootstrap 3 y `public_path()` para assets.

Para un reporte nuevo, copiar la estructura de `AmbienteAsignacionReporteController` y `pages/ambientes/reporte/` como plantilla de partida.
