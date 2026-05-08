# Matricula Especial Temporal (2026-1)

## Objetivo
Este modulo temporal habilita una matricula especial para un subconjunto de alumnos, sin afectar el flujo regular.

## Condicion de elegibilidad
Se aplica solo si se cumple todo:

- `Alumno.Escuela == '37'`
- `Alumno.Curricula == '01'`
- `Alumno.alumno` inicia con `251.`
- `semestre == config('settings.semestre')`

## Cursos permitidos
Fuente de verdad: tabla `Curso` por `id`.

- IDs permitidos: `19784`, `19785`

Nota de mapeo:

- En `Curso` se filtra por `id`.
- En `CursoProgramado` y `CursoProgramadoGrupo` se filtra por `Curso.Curso` (codigo de curso), obtenido desde los registros de `Curso` permitidos.

## Endpoints y rutas agregadas

### API
Archivo: `routes/api.php`

- `GET api/alumno/{alumno}/matricula_especial/create` (`api.alumno.matricula_especial.create`)
- `POST api/alumno/{alumno}/matricula_especial` (`api.alumno.matricula_especial.store`)

Controlador:

- `app/Http/Controllers/Api/Alumno/MatriculaEspecialController.php`

### Web
Archivo: `routes/web/alumnos.php`

- `GET alumno/{alumno}/matricula_especial` (`alumno.matricula_especial.create`)

Controlador:

- `app/Http/Controllers/Web/Alumno/MatriculaController.php::createEspecial`

Vista:

- `resources/views/app/alumno/matricula/create_especial.blade.php`

## Vistas y UI involucradas

- **Nueva vista temporal**: `resources/views/app/alumno/matricula/create_especial.blade.php`
- **Nueva tabla temporal**: `resources/views/app/alumno/matricula/create/table_cursos_disponibles_nifty_especial.blade.php`
  - Selector de grupos en formato: `Seccion X, Grupo Y`
- **Acceso desde ficha de alumno**: `resources/views/app/alumno/show.blade.php`
  - Se agrega card "Matricula especial disponible" bajo la condicion de elegibilidad.

## Policy ajustado
Archivo: `app/Policies/AlumnoPolicy.php` en `matricular()`.

- Se agrego bypass temporal para la condicion especial.
- Si `guard() == 'alumno'`, se preserva `usuario.id == alumno.id`.
- Para otros guards, autoriza el caso especial sin depender del resto de validaciones regulares.

## Persistencia y validaciones
Archivo: `app/Http/Controllers/Api/Alumno/MatriculaEspecialController.php`

- Valida elegibilidad completa.
- Valida curso permitido.
- Valida que `seccion-grupo` exista en `CursoProgramado/CursoProgramadoGrupo`.
- Guarda en `Rendimiento` reutilizando la logica de `Api\\Alumno\\MatriculaController@store`.

## Archivos modificados (inventario rapido)

- `app/Http/Controllers/Api/Alumno/MatriculaEspecialController.php` (nuevo)
- `app/Http/Controllers/Web/Alumno/MatriculaController.php`
- `app/Policies/AlumnoPolicy.php`
- `routes/api.php`
- `routes/web/alumnos.php`
- `resources/views/app/alumno/matricula/create_especial.blade.php` (nuevo)
- `resources/views/app/alumno/matricula/create/table_cursos_disponibles_nifty_especial.blade.php` (nuevo)
- `resources/views/app/alumno/show.blade.php`

## Rollback (retiro del modulo temporal)
Eliminar en este orden:

1. Quitar card de acceso en `resources/views/app/alumno/show.blade.php`.
2. Quitar ruta web `alumno.matricula_especial.create` en `routes/web/alumnos.php`.
3. Quitar metodo `createEspecial` en `Web\\Alumno\\MatriculaController`.
4. Quitar bypass temporal en `AlumnoPolicy::matricular()`.
5. Quitar rutas API `api.alumno.matricula_especial.*` en `routes/api.php`.
6. Eliminar `Api\\Alumno\\MatriculaEspecialController`.
7. Eliminar vistas:
   - `create_especial.blade.php`
   - `table_cursos_disponibles_nifty_especial.blade.php`
8. Eliminar este documento.

## Marcadores de busqueda
Para encontrar todo rapidamente, buscar: `TEMPORAL_MATRICULA_ESPECIAL`.

## Runbook de retiro (5 minutos)

1. Buscar referencias: `TEMPORAL_MATRICULA_ESPECIAL`.
2. Quitar acceso en ficha:
   - remover card en `resources/views/app/alumno/show.blade.php`.
3. Quitar rutas temporales:
   - `routes/web/alumnos.php`: `alumno.matricula_especial.create`
   - `routes/api.php`: `api.alumno.matricula_especial.create/store`
4. Quitar logica temporal:
   - metodo `createEspecial` en `Web\\Alumno\\MatriculaController`
   - bypass temporal en `AlumnoPolicy::matricular()`
5. Eliminar archivos temporales:
   - `app/Http/Controllers/Api/Alumno/MatriculaEspecialController.php`
   - `resources/views/app/alumno/matricula/create_especial.blade.php`
   - `resources/views/app/alumno/matricula/create/table_cursos_disponibles_nifty_especial.blade.php`
6. Verificar:
   - `php artisan route:list --name=matricula_especial` no debe mostrar rutas.
   - `php -l` en archivos tocados.
