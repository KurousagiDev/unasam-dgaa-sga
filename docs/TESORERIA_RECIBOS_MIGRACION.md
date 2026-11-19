# Módulo Recibos / Tesorería — Documentación para migración

Documento de referencia para trasladar la funcionalidad de **selección y registro de recibos de matrícula** desde el SGA actual hacia otro sistema.

> **Alcance:** flujo alumno → listar recibos de Tesorería / Págalo.pe → seleccionar → persistir como voucher en el SGA.  
> **No incluye:** emisión de recibos, cobranza ni administración del sistema Sis Recaudación.

---

## 1. Resumen ejecutivo

| Aspecto | Detalle |
|---|---|
| Origen de datos | BD MySQL externa `unasam_tesoreria` (conexión Laravel `tesoreria`) |
| Destino local | Tabla `sga.vouchers` en SQL Server (conexión `sqlsrv`) |
| Modelo de integración | **Lectura en vivo** + **copia puntual** al seleccionar. No hay sync/job/ETL |
| Llave de cruce alumno | DNI del alumno (`Alumno.Dni` ↔ `personas.numero_documento` / `pagalo_pagos_consolidados.persona_numero_documento`) |
| Llave de cruce recibo↔voucher | `recibos.codigo` / `pagalo.codigo_recibo` ↔ `vouchers.numero` |
| Visualización PDF | URL pública Sis Recaudación: `{APP_URL_TESORERIA}/verificar/{uuid}` |

El SGA **no escribe** en la BD de Tesorería. Solo lee recibos/pagos y materializa la selección en `sga.vouchers`.

---

## 2. Arquitectura

```
┌─────────────────────────────────┐     lectura live      ┌──────────────────────────────┐
│  SGA (SQL Server / sqlsrv)      │ ◄─────────────────── │  Tesorería (MySQL)            │
│                                 │                      │  unasam_tesoreria             │
│  • sga.vouchers                 │                      │  • recibos                    │
│  • sga.tesoreria_criterios_*    │                      │  • personas                   │
│  • Alumno / Semestre / Matrícula│                      │  • precios                    │
│                                 │                      │  • pagalo_pagos_consolidados  │
└─────────────────────────────────┘                      └──────────────────────────────┘
         ▲                                                          │
         │  create voucher                                          │
         │  (copia de campos)                                       │
         └──────────────────────────────────────────────────────────┘
                    al seleccionar recibo o pago Págalo.pe
```

### Autoload / ubicación código

| Elemento | Ubicación |
|---|---|
| Namespace modelos | `Tesoreria\` → `addons/tesoreria/` (`composer.json` PSR-4) |
| Controlador Web (canónico) | `app/Http/Controllers/Web/Alumno/RecibosController.php` |
| Controlador API (legado) | `app/Http/Controllers/Api/Alumno/RecibosController.php` |
| Vistas | `resources/views/app/alumno/recibos/` |
| Rutas | `routes/web/alumnos.php` → `Route::resource('alumno.recibos', ...)` |
| Modelo voucher local | `app/Models/Sga/Voucher.php` → tabla `sga.vouchers` |

**Usar el controlador Web como fuente de verdad** para el traslado. El API está desfasado (sin Págalo.pe, sin filtros de año, flags incorrectos).

---

## 3. Conexión a BD externa

### Config Laravel (`config/database.php`)

```php
'tesoreria' => [
    'driver'   => 'mysql',
    'host'     => env('DB_HOST_TESORERIA', 'localhost'),
    'database' => env('DB_DATABASE_TESORERIA', 'forge'),
    'port'     => env('DB_PORT_TESORERIA', '3306'),
    'username' => env('DB_USERNAME_TESORERIA', 'forge'),
    'password' => env('DB_PASSWORD_TESORERIA', ''),
    'charset'  => 'utf8',
    'collation'=> 'utf8_unicode_ci',
    'prefix'   => '',
    'strict'   => false,
],
```

### Variables de entorno requeridas

| Variable | Descripción |
|---|---|
| `DB_HOST_TESORERIA` | Host MySQL Tesorería |
| `DB_PORT_TESORERIA` | Puerto (default `3306`) |
| `DB_DATABASE_TESORERIA` | Nombre BD (ej. `unasam_tesoreria`) |
| `DB_USERNAME_TESORERIA` | Usuario lectura |
| `DB_PASSWORD_TESORERIA` | Contraseña |
| `APP_URL_TESORERIA` | Base URL pública Sis Recaudación (PDF/verificar) |

En `config/app.php`:

```php
'url_tesoreria' => env('APP_URL_TESORERIA', 'http://localhost'),
```

### Cómo un modelo apunta a Tesorería

```php
protected $connection = 'tesoreria';
protected $table = 'recibos'; // u otra
```

Cualquier query Eloquent sobre esos modelos usa la conexión externa automáticamente. Los `join` a `personas` / `precios` también corren en esa misma conexión.

---

## 4. Catálogo de tablas

### 4.1 BD Tesorería (MySQL) — lectura

#### `recibos` → `Tesoreria\Models\Recibo`

| Columna usada | Rol |
|---|---|
| `id` | PK; se envía como `recibo_id` al seleccionar |
| `codigo` | Número de recibo; se copia a `vouchers.numero` y `vouchers.operacion` |
| `uuid` | Identificador público; se copia a `vouchers.archivo`; arma URL de verificación |
| `monto` | Importe; se copia a `vouchers.monto` |
| `anulado` | boolean; solo se pueden registrar recibos con `anulado = false` |
| `anio` | Filtro temporal (valores hardcodeados en controlador) |
| `persona_id` | FK → `personas.id` |
| `precio_id` | FK → `precios.id`; filtro por criterios de matrícula |
| `created_at` | Se copia a `vouchers.fecha` |

#### `personas` → `Tesoreria\Models\Persona`

| Columna usada | Rol |
|---|---|
| `id` | PK |
| `numero_documento` | **Cruce con alumno:** igual a `Alumno.Dni` |

#### `precios` → `Tesoreria\Models\Precio`

| Columna usada | Rol |
|---|---|
| `id` | PK (= `recibos.precio_id`) |
| `codigo` | Código del concepto de pago (alias `codigo_pago` en listados) |
| `nombre` | Nombre del concepto |

#### `pagalo_pagos_consolidados` → `Tesoreria\Models\PagaloPe`

Vista/tabla consolidada de pagos Págalo.pe. `public $timestamps = false`.

| Columna usada | Rol |
|---|---|
| `id` | PK; se envía como `pagalo_id` al seleccionar |
| `persona_numero_documento` | Cruce con DNI alumno |
| `codigo_recibo` | Se copia a `vouchers.numero` / `archivo` |
| `codigo_oper` | Se copia a `vouchers.operacion` (fallback: `codigo_recibo`) |
| `importe_soles` | Se copia a `vouchers.monto` |
| `fecha` | String `Ymd` (ej. `20260115`); filtro y parseo de fecha |
| `fecha_hora` | Preferida para `vouchers.fecha` |

### 4.2 BD SGA (SQL Server) — puente y persistencia

#### `sga.tesoreria_criterios_pago_tipos` → `Tesoreria\Models\CriterioPago\Tipo`

Catálogo de tipos de pago relevantes para matrícula. Relación `hasMany` → criterios.

Códigos usados en el módulo:

- `matricula_nivelacion`
- `matricula_regular`
- `matricula_extemporanea`
- `matricula_ingresantes`

#### `sga.tesoreria_criterios_pago` → `Tesoreria\Models\CriterioPago`

Mapea cada tipo a un `precio_id` de la BD Tesorería.  
**Importante:** el `precio_id` vive en Tesorería; el criterio vive en el SGA. Mantener este mapeo sincronizado al migrar.

#### `sga.vouchers` → `App\Models\Sga\Voucher`

Persistencia local de la selección. Campos relevantes:

| Campo | Origen (recibo) | Origen (Págalo) |
|---|---|---|
| `tipo` | `'tesoreria'` | `'tesoreria'` |
| `monto` | `recibos.monto` | `importe_soles` |
| `numero` | `recibos.codigo` | `codigo_recibo` |
| `operacion` | `recibos.codigo` | `codigo_oper` ?: `codigo_recibo` |
| `archivo` | `recibos.uuid` | `codigo_recibo` |
| `en_tesoreria` | `true` | `true` |
| `en_pagalo` | `false` | `true` |
| `fecha` | `recibos.created_at` | `fecha_hora` (o parseo de `fecha` Ymd) |
| `valido` | `true` | `true` |
| `motivo` | `'matricula'` | `'matricula'` |
| `semestre` | request | request |
| `user_*` / `validador_*` | usuario autenticado | usuario autenticado |
| `matricula_id` | null al crear; se asigna luego en matrícula | igual |

Accessor: `externo` ≡ `en_tesoreria` (no es columna independiente confiable).

---

## 5. Flujos funcionales a replicar

### 5.1 Listar recibos disponibles (`index` / `create`)

1. Autorizar: policy `puede_registrar_recibos` sobre el alumno.
2. Resolver semestre activo (`inicializarSemestre()`).
3. Obtener `precio_id` válidos:
   ```
   CriterioPago\Tipo
     WHERE codigo IN (matricula_nivelacion, matricula_regular, matricula_extemporanea, matricula_ingresantes)
     → pluck criterios.precio_id
   ```
4. Consultar recibos en Tesorería (pseudocódigo SQL):

```sql
SELECT
  recibos.id, recibos.codigo, recibos.uuid, recibos.monto,
  precios.codigo AS codigo_pago, precios.nombre,
  personas.numero_documento, recibos.anulado
FROM recibos
JOIN personas ON personas.id = recibos.persona_id
JOIN precios  ON precios.id  = recibos.precio_id
WHERE personas.numero_documento = :dni_alumno
  AND recibos.precio_id IN (:precio_ids_criterios)
  AND recibos.anio >= :anio_minimo          -- ver §6
  AND recibos.codigo NOT IN (
        -- códigos ya usados como voucher en OTRO semestre
        SELECT numero FROM sga.vouchers
        WHERE alumno_id = :alumno AND semestre <> :semestre_actual
      )
```

5. Marcar estado contra vouchers del semestre actual:
   - `asignado` = existe voucher con `numero = recibos.codigo`
   - `eliminable` = si hay voucher, solo si `matricula_id` es null
   - `voucher_id` = id del voucher local

### 5.2 Listar pagos Págalo.pe (`create` Web)

```sql
SELECT * FROM pagalo_pagos_consolidados
WHERE persona_numero_documento = :dni
  AND codigo_recibo NOT IN (vouchers de otros semestres)
  AND fecha >= :fecha_minima               -- ver §6 (formato Ymd)
ORDER BY fecha_hora DESC
```

Marcar `asignado` / `eliminable` / `voucher_id` igual que recibos, cruzando por `codigo_recibo` y vouchers con `en_pagalo = true`.

### 5.3 Registrar selección (`store`)

#### Rama `origen = recibo` (default)

1. Validar `recibo_id` requerido.
2. `Recibo::where('anulado', false)->findOrFail(recibo_id)`.
3. Rechazar si ya existe voucher del alumno con `numero = recibo.codigo`.
4. Crear voucher (mapeo §4.2).

#### Rama `origen = pagalo`

1. Validar `pagalo_id` requerido.
2. Cargar `PagaloPe`; abort 403 si `persona_numero_documento ≠ alumno.Dni`.
3. Rechazar si ya existe voucher con `numero = codigo_recibo`.
4. Resolver fecha: preferir `fecha_hora`; si no, parsear `fecha` (`Ymd` → datetime).
5. Crear voucher con `en_pagalo = true`.

### 5.4 Quitar selección (`destroy`)

- Soft/hard delete del voucher local (`sga.vouchers`).
- **No** modifica Tesorería.
- Policy `delete` sobre el voucher.
- Regla de negocio UI: no eliminar si ya está ligado a matrícula (`matricula_id` set).

### 5.5 Verificación visual del recibo

URL: `{APP_URL_TESORERIA}/verificar/{uuid}`

- Recibo Tesorería: usar `recibos.uuid`.
- Voucher ya registrado: usar `vouchers.archivo` (que guarda el uuid o el código según origen).

---

## 6. Reglas de negocio y valores hardcodeados

| Regla | Implementación actual | Acción al migrar |
|---|---|---|
| Solo conceptos de matrícula | Filtro por 4 códigos de `tesoreria_criterios_pago_tipos` | Externalizar / configurar |
| Año mínimo recibos (`index`) | `recibos.anio >= '2023'` | Parametrizar por periodo |
| Año mínimo recibos (`create`) | `recibos.anio >= '2026'` | Parametrizar (hoy está desfasado respecto a `index`) |
| Fecha mínima Págalo | `fecha >= '20260101'` | Parametrizar |
| Un recibo = un voucher | Unique lógico por `vouchers.numero` por alumno | Mantener invariante |
| Recibo no reusable entre semestres | Exclusión `whereNotIn` por códigos de otros semestres | Mantener |
| Recibos anulados | No registrables (`anulado = false`) | Mantener |
| Voucher ligado a matrícula | No eliminable | Mantener |
| Págalo exige coincidencia DNI | 403 si documento no coincide | Mantener (seguridad) |
| Tipo voucher | Siempre `tipo = 'tesoreria'`, `motivo = 'matricula'` | Documentar en destino |

---

## 7. Checklist de traslado

### Infraestructura

- [ ] Credenciales MySQL Tesorería (host, puerto, BD, user, password) en el nuevo entorno
- [ ] Acceso de red desde el nuevo sistema al host MySQL
- [ ] Variable / config `APP_URL_TESORERIA` para iframes/links de verificación
- [ ] Conexión a SQL Server SGA (o destino equivalente) para criterios y vouchers

### Datos / catálogos

- [ ] Migrar o reimplementar tablas puente:
  - `sga.tesoreria_criterios_pago_tipos`
  - `sga.tesoreria_criterios_pago` (con `precio_id` alineados a Tesorería)
- [ ] Definir tabla destino equivalente a `sga.vouchers` con flags `en_tesoreria` / `en_pagalo`
- [ ] Verificar que DNI alumno en el nuevo sistema coincida con `personas.numero_documento`

### Lógica a portar

- [ ] Query de listado recibos (joins `recibos` + `personas` + `precios` + filtro criterios)
- [ ] Query Págalo.pe (`pagalo_pagos_consolidados`)
- [ ] Endpoint/acción de registro (ambas ramas: recibo y pagalo)
- [ ] Endpoint de eliminación de selección
- [ ] Autorización equivalente a `puede_registrar_recibos` / `delete` voucher
- [ ] Integración posterior con matrícula (`matricula_id` en voucher)

### No portar / revisar

- [ ] `Api\Alumno\RecibosController` — legado incompleto; no usarlo como spec
- [ ] Años hardcodeados — no copiar literales; parametrizar
- [ ] Escritura hacia Tesorería — **no existe y no se debe inventar**

### Pruebas mínimas de aceptación

- [ ] Alumno con DNI conocido ve solo sus recibos de conceptos de matrícula
- [ ] Recibo anulado no se puede registrar
- [ ] Mismo código no se registra dos veces
- [ ] Código usado en otro semestre no aparece como disponible
- [ ] Selección crea voucher local con mapeo correcto de campos
- [ ] Selección Págalo valida DNI y setea `en_pagalo`
- [ ] Link `/verificar/{uuid}` abre el comprobante
- [ ] No se puede quitar voucher ya asociado a matrícula
- [ ] Eliminar selección no afecta la BD Tesorería

---

## 8. Mapa de archivos de referencia

```
addons/tesoreria/Models/Recibo.php
addons/tesoreria/Models/Persona.php
addons/tesoreria/Models/Precio.php
addons/tesoreria/Models/PagaloPe.php
addons/tesoreria/Models/CriterioPago.php
addons/tesoreria/Models/CriterioPago/Tipo.php

app/Http/Controllers/Web/Alumno/RecibosController.php   ← implementación canónica
app/Http/Controllers/Api/Alumno/RecibosController.php    ← legado (no usar como spec)
app/Models/Sga/Voucher.php

config/database.php          # conexión 'tesoreria'
config/app.php               # url_tesoreria
routes/web/alumnos.php       # resource alumno.recibos + rutas pagalo mock

resources/views/app/alumno/recibos/index.blade.php
resources/views/app/alumno/recibos/create.blade.php
resources/views/app/alumno/recibos/pagalo_mock.blade.php
```

---

## 9. Notas para el equipo destino

1. **Es integración por lectura remota**, no un dump. El nuevo sistema debe poder consultar MySQL Tesorería en tiempo de request (o cachear con TTL corto si se desea).
2. **La fuente de verdad del pago sigue siendo Tesorería.** El voucher del SGA es solo evidencia/selección para matrícula.
3. **El puente `precio_id` es crítico.** Sin los criterios en el SGA (o su equivalente), el listado traería todos los pagos del alumno o ninguno filtrado correctamente.
4. **Págalo.pe y recibos de caja son dos orígenes** que convergen en la misma tabla `vouchers`, distinguidos por `en_pagalo`.
5. Preferir reimplementar a partir del **controlador Web**, no del API.

---

*Generado a partir del código del SGA (`Web\Alumno\RecibosController` + addon `Tesoreria`). Actualizar este documento si cambian filtros de año, criterios o esquema de Tesorería.*
