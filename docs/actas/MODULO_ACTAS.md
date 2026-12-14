# Módulo de Actas (`addons/certificados`)

Resumen técnico de la implementación del módulo de **Impresión y Configuración de Actas** dentro del addon `certificados`, incluyendo su arquitectura, flujo de impresión, configuración de coordenadas, layouts y secciones principales.

---

## 1. Arquitectura General

El módulo forma parte del addon `addons/certificados`, registrado por `Certificados\CertificadosServiceProvider` bajo:
- **Prefijo de rutas:** `/certificaciones`
- **Prefijo de nombres de ruta:** `certificados.`
- **Namespace de vistas:** `certificados::`
- **Middleware de acceso:** `auth:admin`

### Componentes principales

| Capa | Archivo | Responsabilidad |
|---|---|---|
| **Service Provider** | `addons/certificados/CertificadosServiceProvider.php` | Registra rutas (`/certificaciones`), vistas (`certificados::`) y configuración. |
| **Rutas** | `addons/certificados/routes/web.php` | Define los endpoints de listado, impresión masiva/individual, listado maestro y configuración. |
| **Controlador** | `addons/certificados/Http/Controllers/ActasController.php` | Orquesta consultas a SQL Server (SPs), validación con `App\Acta`, guardado de configuración y generación de PDFs (`Cezpdf` y `SnappyPdf`). |
| **Vistas** | `addons/certificados/resources/views/app/actas/` | Interfaz web en Vue 2 + Quasar (`index`, `configuracion`, `_item_configuracion`) y plantillas de impresión (`maestro`, `print`). |

---

## 2. Rutas del Módulo

Todas las rutas se agrupan bajo `middleware => ['auth:admin']` con prefijo `/certificaciones`:

| Método | URI | Acción | Nombre de ruta | Descripción |
|---|---|---|---|---|
| `GET` | `/certificaciones/escuelas/actas` | `ActasController@index` | `certificados.escuela.actas.index` | Vista principal de gestión e impresión de actas. |
| `GET` | `/certificaciones/escuelas/actas/datos` | `ActasController@datos` | `certificados.escuela.actas.datos` | Devuelve semestres y escuelas iniciales. |
| `GET` | `/certificaciones/escuelas/actas/escuelas` | `ActasController@escuelas` | `certificados.escuela.actas.escuelas` | Lista escuelas disponibles para un semestre. |
| `GET` | `/certificaciones/escuelas/{escuela}/actas/cursos` | `ActasController@cursos` | `certificados.escuela.actas.cursos` | Lista cursos de la escuela con estado de validación (`App\Acta`). |
| `GET` | `/certificaciones/escuelas/{escuela}/actas/maestro` | `ActasController@maestro` | `certificados.escuela.actas.maestro` | Genera PDF del listado maestro de cursos (SnappyPdf). |
| `GET` | `/certificaciones/escuelas/{escuela}/actas/imprimir` | `ActasController@imprimir` | `certificados.escuela.actas.imprimir` | Genera PDF de actas de toda la escuela (Cezpdf). |
| `GET` | `/certificaciones/escuelas/actas/{carga}` | `ActasController@imprimirIndividual` | `certificados.escuela.actas.imprimirIndividual` | Genera PDF de un acta individual por `curso_programado_id` (Cezpdf). |
| `GET` | `/certificaciones/escuelas/actas/configuracion` | `ActasController@configuracion` | `certificados.escuela.actas.configuracion` | Vista de configuración de coordenadas de impresión. |
| `GET` | `/certificaciones/escuelas/actas/configuracion/datos` | `ActasController@configuracionDatos` | `certificados.escuela.actas.configuracion.datos` | Obtiene el JSON de configuración desde BD. |
| `POST` | `/certificaciones/escuelas/actas/configuracion/datos` | `ActasController@configuracionDatosStore` | `certificados.escuela.actas.configuracion.store` | Actualiza el JSON de configuración en BD. |

---

## 3. Cómo se Imprimen las Actas

El módulo utiliza **dos motores de generación de PDF** según el tipo de documento:

### A. Actas Oficiales (Impresión sobre formato preimpreso con `Cezpdf`)

Tanto `imprimir(Escuela $escuela)` (masiva) como `imprimirIndividual($carga)` (individual) generan un PDF tamaño carta (`new Cezpdf('letter')`) posicionando cada texto mediante coordenadas absolutas `(X, Y)` leídas desde la base de datos.

#### Flujo de impresión:
1. **Carga de configuración:** Consulta `sga.configuraciones_generales` en la conexión `sqlsrv` donde `nombre = 'actas'` y decodifica el JSON de coordenadas.
2. **Obtención de datos vía Stored Procedures (`sqlsrv`):**
   - **Masiva (`imprimir`):**
     - `EXEC sga.kw_actas_escuela_cursos ?, ?` (`escuela_id`, `semestre`)
     - `EXEC sga.kw_actas_escuela_alumnos ?, ?` (`escuela_id`, `semestre`)
     - Si `solo_validados=1`, filtra los cursos y alumnos cuyos `curso_programado_id` existan en `App\Acta` con `aprobado = true`.
   - **Individual (`imprimirIndividual`):**
     - `EXEC sga.kw_actas_escuela_cursos_individual ?` (`carga` / `curso_programado_id`)
     - `EXEC sga.kw_actas_escuela_alumnos_individual ?` (`carga` / `curso_programado_id`)
3. **Agrupación y paginación (chunks):**
   - Por cada curso se calculan `matriculados`, `aprobados` y `desaprobados`, y se dividen los alumnos en bloques por página.
   - *Nota:* En `imprimir()` el chunk está fijo en `30` (`$alumnos->chunk(30)`), mientras que en `imprimirIndividual()` usa el valor configurado `$configuracion->alumnos->cantidad`.
4. **Renderizado de cada página (`preparaDatos`):**
   - Crea nueva página con `$pdf->ezNewPage()` cuando corresponde.
   - **Encabezado:** Escuela, código y nombre del curso, docente, paginación (`actual` / `total`), año, semestre, ciclo, currícula, créditos y sección.
   - **Listado de alumnos:** Itera sobre el chunk decrementando `Y` en `$c->alumnos->espaciado` por cada fila. Imprime código, nombre completo, nota en letras (`Helpers\NumerosEnLetras`) + nota numérica `(00)`, y nota de aplazado si `es_aplazado` es verdadero.
   - **Línea separadora:** Si la página tiene menos alumnos que `$c->alumnos->cantidad`, dibuja una línea de guiones bajos (`separador`).
   - **Resumen estadístico:** Cantidad y porcentaje (en negrita) de matriculados, aprobados y desaprobados.
   - **Fecha del acta:** Toma `fecha_acta` del modelo `App\Configuracion` para el semestre correspondiente (o `Carbon::now()` si no existe) e imprime día, mes en mayúsculas y año.
5. **Respuesta HTTP:** Retorna `$pdf->ezOutput()` con header `Content-type: application/pdf`.

### B. Listado Maestro (`SnappyPdf` + Blade)

El método `maestro(Escuela $escuela)` ejecuta `EXEC sga.kw_actas_escuela_cursos_con_alumnos ?, ?` y renderiza la vista `certificados::app.actas.maestro` mediante `Barryvdh\Snappy\Facades\SnappyPdf` (`->stream()`), mostrando una tabla HTML con los cursos, docente y cantidad de matriculados.

---

## 4. Cómo se Configuran las Actas

La configuración permite calibrar las coordenadas `(X, Y)`, el tamaño de fuente y el espaciado para alinear el texto con el formato físico/preimpreso del acta.

### Almacenamiento
- **Conexión:** `sqlsrv`
- **Tabla:** `sga.configuraciones_generales`
- **Registro:** `nombre = 'actas'`
- **Columna:** `configuracion` (objeto JSON)

### Interfaz (`configuracion.blade.php` + `_item_configuracion.blade.php`)
- **Columna izquierda (Formulario):** Incluye el parcial `_item_configuracion.blade.php` para cada parámetro:
  - **Valores simples (`simple => true`):** `fuente`, `alumnos.espaciado`, `alumnos.cantidad`.
  - **Coordenadas `(X, Y)`:**
    - *Cabecera:* `escuela`, `curso.codigo`, `curso.nombre`, `docente`, `paginas.actual`, `paginas.total`, `anio`, `semestre`, `ciclo`, `curricula`, `creditos`, `seccion`.
    - *Cuerpo:* `alumnos.codigo`, `alumnos.nombre`, `alumnos.nota`, `alumnos.aplazado`, `separador`.
    - *Estadísticas:* `matriculados.cantidad`, `matriculados.porcentaje`, `aprobados.cantidad`, `aprobados.porcentaje`, `desaprobados.cantidad`, `desaprobados.porcentaje`.
    - *Fecha:* `fecha.dia`, `fecha.mes`, `fecha.anio`.
- **Columna derecha (Vista previa):** Un `<iframe>` que carga un acta de ejemplo (`/certificaciones/escuelas/actas/161110?rand=...`). Al pulsar **Guardar**, se envía un `POST` a `/certificaciones/escuelas/actas/configuracion/datos` y se actualiza `random = Math.random()` para recargar automáticamente el PDF en el iframe.

### Observaciones técnicas a tener en cuenta
- En `ActasController::preparaDatos()`, las coordenadas `Y` de `anio` y `semestre` están fijas en `700` en lugar de usar `$c->anio->y` y `$c->semestre->y`.
- En `configuracion.blade.php`, el `iframe` de vista previa apunta a un ID de carga fijo (`161110`).
- La vista `print.blade.php` actualmente es un placeholder vacío que extiende `print.layout` y no es invocada por `ActasController`.

---

## 5. Layouts Importantes y Secciones del Módulo

### 1. Layout principal web: `certificados::layouts.app`
Ubicación: `addons/certificados/resources/views/layouts/app.blade.php`

Es el layout utilizado por `index.blade.php` y `configuracion.blade.php`.
- **Stack frontend:** Vue 2, `vue-resource` (con `X-CSRF-TOKEN` global), Quasar Framework (`v1.0.0-beta`), Lodash, SheetJS (`xlsx`) y Material Icons / MDI.
- **Estructura Quasar (`<q-layout view="hHh LpR lFr" id="app">`):**
  - `@include('certificados::layouts._header')`: Barra superior.
  - `@include('certificados::layouts._menubar')`: Drawer lateral izquierdo (`leftDrawerOpen`). Para el guard `admin`, incluye la sección **Actas** con accesos directos a *Impresión de actas* y *Configuración*.
  - `<q-page-container>` / `<q-page>`: Contenedor principal con barra sticky superior (`<q-page-sticky>`).
- **Secciones Blade (`@yield`):**
  - `@yield('css')`: Estilos adicionales en `<head>`.
  - `@yield('title')`: Contenido del `<q-toolbar>` sticky superior (título de la página y acciones).
  - `@yield('content')`: Cuerpo principal de la vista (tarjetas `<q-card>`, filtros, tablas `<q-table>`).
  - `@yield('js')`: Scripts de la vista (instancia `new Vue({ el: '#app', ... })`).

### 2. Layout de impresión PDF (HTML): `print.layout`
Ubicación: `resources/views/print/layout.blade.php`

Es el layout utilizado por `maestro.blade.php` (y `print.blade.php`).
- **Estilos embebidos:** Incluye directamente `public/css/main.css`, `public/css/bootstrap.css` y FontAwesome, configurando reglas de salto de página (`page-break-inside: avoid`) y fuente `DejaVu Sans` para compatibilidad con `wkhtmltopdf` / `SnappyPdf`.
- **Cabecera institucional:** `maestro.blade.php` incluye `@include('auth._header')` (`resources/views/auth/_header.blade.php`), que muestra los logos de UNASAM y OGE.
- **Secciones Blade (`@yield`):**
  - `@yield('title')`: Título del documento.
  - `@yield('css')`: Estilos personalizados para impresión.
  - `@yield('content')`: Contenido imprimible.
  - `@yield('js')`: Scripts opcionales.

---

## 6. Resumen de Vistas en `addons/certificados/resources/views/app/actas/`

| Vista | Layout | Función |
|---|---|---|
| `index.blade.php` | `certificados::layouts.app` | Selector de escuela y semestre, checkbox *Solo imprimir validados*, botón de impresión masiva, botón de *Listado maestro* y tabla `<q-table>` de cursos con estado de validación e impresión individual. |
| `configuracion.blade.php` | `certificados::layouts.app` | Editor de coordenadas `(X, Y)` y parámetros globales con vista previa en vivo vía `<iframe>`. |
| `_item_configuracion.blade.php` | *(Parcial)* | Componente Blade reutilizable que renderiza un input simple o un par de inputs `X` / `Y` enlazados con `v-model="c.<variable>"`. |
| `maestro.blade.php` | `print.layout` | Plantilla HTML para el PDF del listado maestro de cursos por escuela y semestre. |
| `print.blade.php` | `print.layout` | Plantilla vacía (sin uso actual en `ActasController`). |
