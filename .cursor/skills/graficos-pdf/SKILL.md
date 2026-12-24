---
name: graficos-pdf
description: >-
  Aplica gráficos en PDFs del SGA generados con Snappy y wkhtmltopdf 0.12.4.
  Usar cuando el usuario pida un gráfico en un PDF, habilitar JavaScript en
  Snappy, usar Chart.js o Highcharts en una vista print, o diagnosticar un
  gráfico en blanco o un crash de wkhtmltopdf.
---

# Gráficos en PDFs del SGA

Guía operativa para poner gráficos en vistas `print.layout` convertidas con wkhtmltopdf 0.12.4.

El detalle de polyfills, diagnóstico y comandos está en `docs/instrucciones/GRAFICOS_PDF.md`.

## Elegir el enfoque

1. Si el gráfico es de notas 0–20 o barras simples, usar **HTML/CSS** como en `avance_notas/print.blade.php` y `boleta_notas/show.blade.php`. No hace falta JavaScript.
2. Si hace falta torta, líneas o series complejas, usar una **librería ES5**:
   - Highcharts 5.0.4: `public/js/plugins/highcharts.js`
   - Chart.js 2.9.4: `public/js/plugins/chart2.9.4.js`
3. No usar Chart.js 4 (`public/js/plugins/chart.js`) en PDF: es ES6 y wkhtmltopdf no lo parsea. Si comparte `<script>` con Highcharts, también tumba ese gráfico.

No migrar la vista PDF a Nifty 3.

## Barras HTML/CSS

- Ancho de barra: `min(100, max(0, $nota * 5))` por ciento.
- Umbral 11: `.barra-umbral { left: 55%; }`.
- Colores de curso: `color_curso()` / `color_curso_fuente()`.
- Forzar impresión de fondos con `print-color-adjust: exact`.

## Librería JS

1. Inlinear el archivo con `include(public_path() . '/js/plugins/...')`. No usar CDN ni `asset()`.
2. Cada librería en su propio `<script>`.
3. Si es Chart.js 2, insertar antes los polyfills de `docs/instrucciones/GRAFICOS_PDF.md`: `Function.prototype.bind`, `requestAnimationFrame` y `setLineDash`.
4. Dar al contenedor ancho y alto en píxeles. En este motor `body.clientWidth` e `innerWidth` valen 0; un canvas responsive queda en ancho 0.
5. En Chart.js 2 usar `responsive: true` y `maintainAspectRatio: false`. No usar `responsive: false` ni `animation: false`.
6. En el controlador:

```php
$pdf->setOption('enable-javascript', true);
$pdf->setOption('javascript-delay', 2000);
$pdf->setOption('no-stop-slow-scripts', true);
```

## Si el gráfico no aparece

- Highcharts desapareció: buscar un `SyntaxError` por Chart.js 4 u otro ES6.
- Chart.js `'undefined' is not a function`: faltan polyfills.
- Canvas en blanco: falta ancho fijo en el contenedor.
- wkhtmltopdf se cae: revisar `setLineDash`, `responsive: false` y `animation: false`.
- Verificar con `wkhtmltoimage` y las mismas opciones de JavaScript.
