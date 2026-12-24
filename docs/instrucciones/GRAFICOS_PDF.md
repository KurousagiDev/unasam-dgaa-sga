# Gráficos en PDFs del SGA

Guía para incluir gráficos en reportes PDF generados con Snappy + wkhtmltopdf.

El motor del proyecto es **wkhtmltopdf 0.12.4** (Qt 4.8.7 / WebKit). Ese entorno no se comporta como un navegador actual: JavaScript moderno, canvas responsive y algunas APIs de canvas fallan o dejan el gráfico en blanco.

Para la generación general de PDFs, ver [GENERACION_PDF.md](GENERACION_PDF.md).

---

## Qué enfoque usar

| Caso | Enfoque | JavaScript |
|------|---------|------------|
| Barras de notas 0–20, umbral 11, pocos cursos | Barras HTML/CSS como en avance de notas y boleta | No |
| Torta, líneas, series múltiples, leyendas complejas | Librería JS compatible con ES5 | Sí |

Si el gráfico se puede resolver con tablas, `div` y CSS, preferir esa vía. No depende de JavaScript y wkhtmltopdf la imprime de forma estable.

Referencias actuales:

- `resources/views/app/alumno/reportes/avance_notas/print.blade.php`
- `resources/views/app/alumno/reportes/boleta_notas/show.blade.php`

---

## Barras HTML/CSS (recomendado para notas)

Escala 0–20: el ancho de la barra es `nota * 5` por ciento. La línea de aprobación (11) queda en `left: 55%`.

```blade
<div class="progress">
    @if(is_numeric($curso->promedio))
        <div class="progress-bar {{ $curso->promedio >= 11 ? 'progress-bar-success' : 'progress-bar-danger' }}"
             style="width: {{ min(100, max(0, $curso->promedio * 5)) }}%;"></div>
    @endif
    <div class="barra-umbral"></div>
</div>
```

Requisitos de impresión:

- `print-color-adjust: exact` y `-webkit-print-color-adjust: exact` en barras y fondos.
- Contenedor `position: relative` para la línea de umbral.
- Evitar JavaScript y canvas.

---

## Gráfico con librería JS

Usar solo si las barras HTML no alcanzan.

### Librerías del proyecto

| Archivo | Versión | ¿Sirve en PDF? |
|---------|---------|----------------|
| `public/js/plugins/highcharts.js` | Highcharts 5.0.4 | Sí. SVG + ES5. |
| `public/js/plugins/chart2.9.4.js` | Chart.js 2.9.4 | Sí, con polyfills y tamaño fijo. |
| `public/js/plugins/chart.js` | Chart.js 4.6.3 | No. Es ES6; WebKit de wkhtmltopdf no lo parsea. |

Si Chart.js 4 se carga en el mismo `<script>` que Highcharts, el `SyntaxError` impide también el gráfico de Highcharts. Cada librería va en su propia etiqueta `<script>`.

En PDF no usar CDN ni `asset()`. Inlinear el archivo:

```blade
<script>
    @php
        include(public_path() . '/js/plugins/highcharts.js');
    @endphp
</script>
```

### Opciones de Snappy

Sin JavaScript el gráfico no se dibuja. En el controlador:

```php
$pdf = PDF::loadView('ruta.vista', $datos)->setPaper('a4');
$pdf->setOption('enable-javascript', true);
$pdf->setOption('javascript-delay', 2000);
$pdf->setOption('no-stop-slow-scripts', true);

return $pdf->stream('reporte.pdf');
```

`javascript-delay` da tiempo a que el gráfico termine de pintarse antes de capturar la página.

### Polyfills para Chart.js 2

wkhtmltopdf 0.12.4 no trae `Function.prototype.bind` ni `requestAnimationFrame`. Además, `setLineDash([])` puede tumbar el proceso. Incluir este bloque **antes** de la librería:

```html
<script>
    if (!Function.prototype.bind) {
        Function.prototype.bind = function (thisp) {
            var fn = this;
            return function () {
                return fn.apply(thisp, arguments);
            };
        };
    }
    window.requestAnimationFrame = window.requestAnimationFrame || function (cb) {
        return setTimeout(cb, 16);
    };
    window.cancelAnimationFrame = window.cancelAnimationFrame || function (id) {
        clearTimeout(id);
    };
    (function () {
        var proto = window.CanvasRenderingContext2D && CanvasRenderingContext2D.prototype;
        if (!proto) {
            return;
        }
        var original = proto.setLineDash;
        proto.setLineDash = function (dash) {
            if (!original) {
                return;
            }
            if (!dash || !dash.length) {
                dash = [1, 0];
            }
            return original.call(this, dash);
        };
    })();
</script>
```

Highcharts no necesita estos polyfills.

### Tamaño del canvas

En este motor, `document.body.clientWidth` y `window.innerWidth` valen 0. Chart.js en modo responsive mide el padre y deja el canvas en `0×alto`: el gráfico se inicializa y no se ve.

El contenedor debe tener ancho y alto en píxeles:

```html
<div style="position: relative; width: 700px; height: 320px;">
    <canvas id="grafico" width="700" height="320"></canvas>
</div>
```

Opciones de Chart.js 2 que funcionaron:

```javascript
options: {
    responsive: true,
    maintainAspectRatio: false
}
```

Evitar `responsive: false` y `animation: false`: en wkhtmltopdf 0.12.4 pueden provocar segmentation fault. Si hace falta acortar la animación, usar `animation: { duration: 0 }`.

Highcharts necesita un contenedor con alto explícito; el ancho puede tomarlo del layout con más tolerancia que Chart.js.

### Checklist

- [ ] Vista PDF con `print.layout`, no Nifty 3.
- [ ] Librería ES5 inlined con `public_path()`.
- [ ] Un `<script>` por librería.
- [ ] Polyfills si se usa Chart.js 2.
- [ ] Contenedor con ancho y alto en px.
- [ ] `enable-javascript`, `javascript-delay` y `no-stop-slow-scripts`.
- [ ] Comprobar el PDF; si el gráfico no aparece, renderizar la misma vista con `wkhtmltoimage`.

---

## Diagnóstico rápido

| Síntoma | Causa probable | Qué hacer |
|---------|----------------|-----------|
| No aparece ningún gráfico, tampoco Highcharts | Chart.js 4 u otro ES6 en un script compartido | Quitar Chart.js 4; separar scripts |
| Chart.js lanza `'undefined' is not a function` | Falta `Function.prototype.bind` | Agregar polyfills |
| Canvas en blanco, Chart.js “ok” | Padre sin ancho; canvas queda en 0 | Ancho fijo en px en el contenedor |
| wkhtmltopdf se cae al pintar | `setLineDash` vacío, `responsive: false` o `animation: false` | Polyfill de `setLineDash`; no usar esas opciones |
| Highcharts sí y Chart.js no | Falta polyfill, delay o tamaño | Revisar checklist de Chart.js 2 |

Binarios útiles:

- `vendor/h4cc/wkhtmltopdf-amd64/bin/wkhtmltopdf-amd64`
- `vendor/h4cc/wkhtmltoimage-amd64/bin/wkhtmltoimage-amd64`

```bash
vendor/h4cc/wkhtmltoimage-amd64/bin/wkhtmltoimage-amd64 \
  --enable-javascript --javascript-delay 2000 --width 900 \
  vista.html salida.png
```
