<div class="mainnav__categoriy pt-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Mi cuenta</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', [ 'id' => 'preferencias', 'url' => '/preferencias', 'icon' => 'pli-gear', 'text' => 'Preferencias'])
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Alumnos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda'])
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Contraseñas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'rci_bloque_index', 'url' => route('reportes.rci'), 'text' => 'RCI en bloque'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas'])
                {{--Matriculados sin pago--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago'])
                {{--Alumnos en riesgo acdémico--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('riesgo_academico.index'), 'text' => 'Riesgo académico'])
                {{--Tercera vez mismo docente--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente'])
                {{--Matriculas Eliminadas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas'])
            </ul>
        </li>
    </ul>
</div>
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Docentes</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => route('trabajador.index'), 'icon' => 'pli-search-people','text' => 'Búsqueda'])
        <li  class="nav-item has-sub">
            <a href="#" id="alumno_fichas" class="mininav-toggle nav-link collapsed"><i class="pli-file fs-5 me-2"></i>
                <span class="nav-label ms-1">Reportes</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Contraseñas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'), 'text' => 'Legajos docentes'])
                {{--Matriculados sin pago--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago'])
                {{--Alternativas docentes--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()), 'text' => 'Alternativas docentes'])
            </ul>
        </li>
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Integración</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'integracion_index', 'url' => route('integracion.index'), 'icon' => 'pli-pie-chart','text' => 'Sistemas integrados'])
    </ul>
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Universidad</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_index', 'url' => '/indicadores', 'icon' => 'pli-bar-chart','text' => 'Búsqueda'])
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-book fs-5 me-2"></i>
                <span class="nav-label ms-1">Escuelas</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]), 'text' => 'Solicitud de cursos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher','text' => 'Validación de váuchers'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/validacion_matricula','text' => 'Validación de matrícula'])
        
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_planes_index', 'url' => '/escuela/verplanes', 'text' => 'Planes actualizados'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_carga_create', 'url' => route('escuela.carga.create', user()->escuelas->first()), 'text' => 'Programación de carga'])
        
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'text' => 'Oferta de cursos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_criticos_virtuales_index', 'url' => '/escuelas/'.user()->escuelas->first()->id.'/criticos_virtuales', 'text' => 'Cursos críticos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'text' => 'Requerimiento de cursos'])
        
                {{--Escuelas--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_index', 'url' => route('escuela.index'), 'text' => 'Índice'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_egresados_index', 'url' => route('escuela.egresados.index', user()->escuelas->first()),'text' => 'Egresados'])
        
                {{--Plan Curricular--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()), 'text' => 'Plan curricular'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.reporte.consolidado.index', [user()->escuelas->first(),'semestre'=>'2019-1']), 'text' => 'Reporte consolidado'])
        
                {{--planes de estudios actualizados--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_calidad', 'url' => route('plan_calidad'), 'text' => 'Ver planes'])
        
                {{--Horarios--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'text' => 'Horarios'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_convalidacion_interna_index', 'url' => route('escuela.convalidacion_interna.index', user()->escuelas->first()), 'text' => 'Convalidaciones internas'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_cuadro_meritos_index', 'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),'text' => 'Reporte de cuadro de méritos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()), 'text' => 'Reportes curriculares'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()), 'text' => 'Impresión de preactas'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()), 'text' => 'Cambio de grupos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_encuestas_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()),'text' => 'Encuestas por alumno'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_reportes_orden_merito', 'url' => route('app.escuela.reportes.orden_merito', user()->escuelas->first()), 'text' => 'Costancia de rendimiento académico'])
            </ul>
        </li>
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-university fs-5 me-2"></i>
                <span class="nav-label ms-1">Facultades</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'facultad_index', 'url' => route('facultad.index'), 'text' => 'Índice'])
                {{--Resoluciones--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'resolucion_index', 'url' => route('resolucion.index'), 'text' => 'Resoluciones'])
            </ul>
        </li> 
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-office fs-5 me-2"></i>
                <span class="nav-label ms-1">Departamentos</span>
            </a>
            <ul class="mininav-content nav collapse">
                   {{--Encuesta Académica--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos()->first()->id]), 'text' => 'Resultados encuestas'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.carga.index', user()->departamentos()->first()), 'text' => 'Carga y horarios docentes'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_procesos_carga_academica_index', 'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()), 'text' => 'Distribución de carga académica'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'trabajador_actualizacion_datos_laborales_index', 'url' => route('trabajador.actualizacion-datos-laborales.index'), 'text' => 'Actualización de datos laborales'])
            </ul>
        </li>
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-library fs-5 me-2"></i>
                <span class="nav-label ms-1">Biblioteca</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_docentes_todos', 'url' => route('biblioteca.departamento.todos'), 'text' => 'Docentes'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_docentes', 'url' => route('biblioteca.departamento'), 'text' => 'Docentes por departamento'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_alumnos_todos', 'url' => route('biblioteca.escuela.todos'), 'text' => 'Alumnos'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_alumnos', 'url' => route('biblioteca.escuela'), 'text' => 'Alumnos por escuela'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_libros', 'url' => route('biblioteca.libros'), 'text' => 'Materiales'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'biblioteca_libros_todos', 'url' => route('biblioteca.libros.todos'), 'text' => 'Materiales por escuela'])
            </ul>
        </li>
       @if(user()->administrador() && user()->id === 49)
            <li class="nav-item has-sub">
                <a href="#" class="mininav-toggle nav-link collapsed">
                    <i class="pli-gear fs-5 me-2"></i>
                    <span class="nav-label ms-1">Administración general</span>
                </a>
                <ul class="mininav-content nav collapse">
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'escuela_alternativas_horarios_index',
                        'url' => route('escuela.alternativas_horarios.index', [user()->escuelas->first()]),
                        'text' => 'Alternativas de horarios disponibles de cursos'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'escuelas_validacion_horario_index',
                        'url' => route('escuelas.validacion_horario.index'),
                        'text' => 'Validación de horarios'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'escuelas_procesos_index',
                        'url' => route('escuelas.procesos.index'),
                        'text' => 'Procesos por escuela'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'ambientes_index',
                        'url' => route('ambientes.index'),
                        'text' => 'Ambientes'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'ambientes_asignacion_index',
                        'url' => route('ambientes.asignacion.index'),
                        'text' => 'Asignación de ambientes'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'duraciones_index',
                        'url' => route('duraciones.index'),
                        'text' => 'Duraciones de semestre'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'normalizar_matricula_index',
                        'url' => route('normalizar_matricula.index'),
                        'text' => 'Normalizar matrícula'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'alumno_transferencia_barranca_buscar',
                        'url' => route('alumno.transferencia_barranca.buscar'),
                        'text' => 'Transferencia de Barranca'
                    ])
                    @include('layouts.nifty3.navigation._sidebar_item', [
                        'id' => 'documentos_normativa_index',
                        'url' => route('documentos_normativa.index'),
                        'text' => 'Documentos normativa'
                    ])
                </ul>
            </li>
       @endif
    </ul>
</div>

@if(user()->administrador())
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Carga mensual</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'curso_modalidad_dictado_index', 'url' => route('curso-modalidad-dictado.index'), 'icon' => 'pli-calendar-4', 'text' => 'Modalidad de dictado'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_cargas_mensual_crear', 'url' => route('departamento.cargas.createMensual'), 'icon' => 'pli-add', 'text' => 'Crear carga mensual'])
    </ul>
</div>
@endif

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Administración</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-diploma-2 fs-5 me-2"></i>
                <span class="nav-label ms-1">Actas</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'actas_create', 'url' => route('actas.create'), 'text' => 'Listado'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'actas_create', 'url' => '/indicadores/actas/'.config('settings.semestre'), 'text' => 'Indicadores'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'alumno_convalidaciones_index', 'url' => route('alumno.convalidaciones.index'), 'text' => 'Convalidaciones de alumnos'])
            </ul>
        </li>
    </ul>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-spell-check fs-5 me-2"></i>
                <span class="nav-label ms-1">Evaluaciones</span>
            </a>
            <ul class="mininav-content nav collapse">
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.evaluacion.index'), 'text' => 'Lista de evaluaciones'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.progreso.index'), 'text' => 'Mis evaluaciones tomadas'])
            </ul>
        </li>
    </ul>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-spell-check-abc fs-5 me-2"></i>
                <span class="nav-label ms-1">Supervisiones</span>
            </a>
            <ul class="mininav-content nav collapse">

                {{--Formato S04--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.index', user()->departamentos()->first()), 'text' => 'Resumen S04'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_s04_create', 'url' => route('supervision.departamento.s04.create', user()->departamentos()->first()), 'text' => 'Supervisión S04'])
                
                {{--Formato S05--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'departamento_s5_create', 'url' => route('supervision.escuela.s05.create', user()->escuelas()->first()), 'text' => 'Supervisión S05'])
                     
             
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'supervision_asistencia_index', 'url' => route('supervision.asistencia.index'), 'text' => 'Supervisión docente'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s06.index'), 'text' => 'Formatos S06'])
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s07.index'), 'text' => 'Formatos S07'])
            </ul>
        </li>
    </ul>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        <li  class="nav-item has-sub">
            <a href="#" class="mininav-toggle nav-link collapsed"><i class="pli-spell-check-abc fs-5 me-2"></i>
                <span class="nav-label ms-1">Otros</span>
            </a>
            <ul class="mininav-content nav collapse">
                {{--Formato S04--}}
                @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'Cursos pronabec', 'url' => route('supervision.departamento.s04.index', user()->departamentos()->first()), 'text' => 'Resumen S04'])
            </ul>
        </li>
    </ul>
    
</div>

<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Autenticación y seguridad</h6>
    
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        {{--Usuarios--}}
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'user_index', 'url' => route('user.index'), 'icon' => 'pli-male-female', 'text' => 'Usuarios'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'activar_horarios_index', 'url' => route('configuraciones.activar_horarios'), 'icon' => 'pli-calendar-4', 'text' => 'Activar carga y horarios'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'lecturas_anuncios_index', 'url' => route('configuraciones.lecturas_anuncios'), 'icon' => 'pli-checked', 'text' => 'Lectura de anuncios'])
        {{--Roles--}}
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'role_index', 'url' => route('rol.index'), 'icon' => 'pli-id-3', 'text' => 'Roles'])
        {{--Permisos--}}
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'permiso_index', 'url' => route('permiso.index'), 'icon' => 'pli-professor', 'text' => 'Permisos'])
    </ul>
</div>
