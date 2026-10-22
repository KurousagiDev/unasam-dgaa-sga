<li class="list-divider"></li>
@include('layout.sidebar._sidebar_item', ['id' => 'escuela_actas_index', 'url' => '/certificaciones/escuelas/actas', 'icon' => 'ti-printer','text' => 'Impresión de actas', 'is_title' => true])
<li class="list-header">Alumnos</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'icon' => 'ti-search','text' => 'Búsqueda', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-file-pdf-o"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Contraseñas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'rci_bloque_index', 'url' => route('reportes.rci'), 'text' => 'RCI en bloque', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'password_alumno_index', 'url' => route('escuela.alumno.password.index', user()->escuelas->first()), 'text' => 'Contraseñas', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
        {{--Alumnos en riesgo acdémico--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'riesgoacademico_index', 'url' => route('riesgo_academico.index'), 'text' => 'Riesgo académico', 'is_title' => false])
        {{--Tercera vez mismo docente--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('report.terceravez_mismodocente'), 'text' => 'Tercera vez con el mismo docente', 'is_title' => false])
        {{--Matriculas Eliminadas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index2', 'url' => route('escuela.cruces.index', [user()->escuelas()->first()->getId()]), 'text' => 'Matriculas Eliminadas', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="ti-package"></i>
        <span class="menu-title">Procesos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Búsqueda de alumnos--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'text' => 'Alumnos', 'is_title' => false])
        {{--Búsqueda de docentes--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'), 'text' => 'Docentes', 'is_title' => false])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Docentes</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('trabajador.index'), 'icon' => 'fa fa-search','text' => 'Búsqueda', 'is_title' => true])
<li>
    <a href="#">
        <i class="ti-file"></i>
        <span class="menu-title">Reportes</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Legajos Docentes--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('docente.index'), 'text' => 'Legajos docentes', 'is_title' => false])
        {{--Matriculados sin pago--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'sinpago_index', 'url' => route('escuela.matricula.sinpago.index', user()->escuelas->first()), 'text' => 'Matriculados sin pago', 'is_title' => false])
        {{--Alternativas docentes--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'docente_index', 'url' => route('escuela.report.alternativas_mismodocente', user()->escuelas->first()), 'text' => 'Alternativas docentes', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="fa fa-refresh"></i>
        <span class="menu-title">Procesos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Búsqueda de alumnos--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => route('alumno.index'), 'text' => 'Alumnos', 'is_title' => false])
        {{--Búsqueda de docentes--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('trabajador.index'), 'text' => 'Docentes', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'suspension_index', 'url' => route('suspension.index'), 'text' => 'Suspender Clases', 'is_title' => false])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Integración</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => '/integracion', 'icon' => 'fa fa-pie-chart','text' => 'Sistemas integrados', 'is_title' => true])

<li class="list-divider"></li>
<li class="list-header">Universidad</li>
@include('layout.sidebar._sidebar_item', ['id' => 'alumno_index', 'url' => '/indicadores', 'icon' => 'fa fa-bar-chart','text' => 'Indicadores de gestión', 'is_title' => true])
<li>
    <a href="#">
        <i class="fa fa-book"></i>
        <span class="menu-title">Escuelas</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]), 'text' => 'Solicitud de cursos'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/voucher','text' => 'Validación de váuchers'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_voucher_index', 'url' => '/escuela/' . user()->escuelas->first()->id . '/validacion_matricula', 'text' => 'Validación de matrícula'])

        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_planes_index', 'url' => '/escuela/verplanes', 'text' => 'Planes actualizados'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_carga_create', 'url' => route('escuela.carga.create', user()->escuelas->first()), 'text' => 'Programación de carga'])

        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_curso_semestre_index', 'url' => route('escuela.curso_semestre.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'text' => 'Oferta de cursos'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_criticos_virtuales_index', 'url' => '/escuelas/'.user()->escuelas->first()->id.'/criticos_virtuales', 'text' => 'Cursos críticos'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> config('settings.semestre')]), 'text' => 'Requerimiento de cursos'])

        {{--Escuelas--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_index', 'url' => route('escuela.index'), 'text' => 'Índice', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_egresados_index', 'url' => route('escuela.egresados.index', user()->escuelas->first()), 'text' => 'Egresados'])

        {{--Plan Curricular--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'plan_index', 'url' => route('escuela.plancurricular.index', user()->escuelas->first()), 'text' => 'Plan curricular'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.reporte.consolidado.index', [user()->escuelas->first(),'semestre'=>'2019-1']), 'text' => 'Reporte consolidado'])

        {{--planes de estudios actualizados--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'plan_calidad', 'url' => route('plan_calidad'), 'text' => 'Ver planes'])

        {{--Horarios--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'text' => 'Horarios'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_convalidacion_interna_index', 'url' => route('escuela.convalidacion_interna.index', user()->escuelas->first()), 'text' => 'Convalidaciones internas'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_cuadro_meritos_index', 'url' => route('escuela.cuadro_meritos.index', user()->escuelas->first()),'text' => 'Reporte de cuadro de méritos'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_equivalencias_index', 'url' => route('escuela.equivalencias.index', user()->escuelas->first()), 'text' => 'Reportes curriculares'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_preactas_index', 'url' => route('escuela.preactas.index', user()->escuelas->first()), 'text' => 'Impresión de preactas'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_habilitar_formulas_index', 'url' => route('escuela.habilitar_formulas.index', user()->escuelas->first()), 'text' => 'Habilitar fórmulas vencidas'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()), 'text' => 'Cambio de grupos'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_alumno_index', 'url' => route('escuela.alumnos.index', user()->escuelas->first()), 'text' => 'Reporte de matriculados'])

        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_encuestas_index', 'url' => route('escuela.encuesta.index', user()->escuelas->first()),'text' => 'Encuestas por alumno'])
        @include('layout.sidebar._sidebar_item', ['id' => 'escuela_reportes_orden_merito', 'url' => route('app.escuela.reportes.orden_merito', user()->escuelas->first()), 'text' => 'Costancia de rendimiento académico'])


        <a href="{{route('escuela.reincorporacion.index', [user()->escuelas->first()])}}">
            <div>
                Matrícula por <br>reincorporación
                <div class="label label-success pull-right">N</div>
            </div>
        </a>
    </ul>
</li>
@if(user()->administrador() && user()->id === 49)
    <li>
        <a href="#">
            <i class="ti-settings"></i>
            <span class="menu-title">Administración general</span>
            <i class="arrow"></i>
        </a>
        <ul class="collapse">
            @include('layout.sidebar._sidebar_item', [
                'id' => 'escuela_alternativas_horarios_index',
                'url' => route('escuela.alternativas_horarios.index', [user()->escuelas->first()]),
                'text' => 'Alternativas de horarios disponibles de cursos',
                'is_title' => false
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'escuelas_validacion_horario_index',
                'url' => route('escuelas.validacion_horario.index'),
                'text' => 'Validación de horarios',
                'is_title' => false
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'escuelas_procesos_index',
                'url' => route('escuelas.procesos.index'),
                'text' => 'Procesos por escuela',
                'is_title' => false
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'ambientes_index',
                'url' => route('ambientes.index'),
                'text' => 'Ambientes',
                'is_title' => false
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'ambientes_asignacion_index',
                'url' => route('ambientes.asignacion.index'),
                'text' => 'Asignación de ambientes',
                'is_title' => false
            ])
            @include('layout.sidebar._sidebar_item', [
                'id' => 'alumno_transferencia_barranca_buscar',
                'url' => route('alumno.transferencia_barranca.buscar'),
                'text' => 'Transferencia de Barranca',
                'is_title' => false
            ])
        </ul>
    </li>
@endif
<li>
    <a href="#">
        <i class="ti-bookmark-alt"></i>
        <span class="menu-title">Facultades</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Facultades--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'facultad_index', 'url' => route('facultad.index'), 'text' => 'Índice', 'is_title' => false])
        {{--Resoluciones--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'resolucion_index', 'url' => route('resolucion.index'), 'text' => 'Resoluciones', 'is_title' => false])

    </ul>
</li>
<li>
    <a href="#">
        <i class="fa fa-building-o"></i>
        <span class="menu-title">Departamentos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_cursos_index', 'url' => route('departamento.reportes.cursos', [user()->departamentos->first()]), 'text' => 'Matriculados por curso', 'is_title' => false])
        {{--Encuesta Académica--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'encuesta_academica_index', 'url' => route('encuesta_academica.index', ['departamento' => user()->departamentos()->first()->id]),
        'icon' => 'ti-calendar', 'text' => 'Resultados encuestas', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'trabajador_index', 'url' => route('departamento.carga.index', user()->departamentos()->first()),
         'text' => 'Carga y horarios docentes', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_procesos_carga_academica_index', 'url' => route('departamento.procesos.carga_academica', user()->departamentos()->first()), 'icon'=>'ti-ruler-pencil', 'text' => 'Distribución de carga académica', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_procesos_cumplimiento_index2', 'url' => route( 'departamento.cumplimiento.indexNotas', user()->departamentos()->first()), 'icon' => 'ti-check-box', 'text' => 'Ingreso de notas a tiempo', 'is_title' => true, ])

        @include('layout.sidebar._sidebar_item', [
            'id' => 'departamento_actas_index',
            'url' => route('departamento.actas.index', [
                user()->departamentos()->first()
            ]),
            'icon' => 'ti-check',
            'text' => 'Constancia de validación de actas',
            'is_title' => true,
        ])
        @include('layout.sidebar._sidebar_item', ['id' => 'trabajador_actualizacion_datos_laborales_index', 'url' => route('trabajador.actualizacion-datos-laborales.index'), 'text' => 'Actualización de datos laborales', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="fa fa-book"></i>
        <span class="menu-title">Biblioteca</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Encuesta Académica--}}

        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_docentes_todos', 'url' => route('biblioteca.departamento.todos'),
         'text' => 'Docentes', 'icon' => 'pli-teacher', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_docentes', 'url' => route('biblioteca.departamento'),
        'icon' => 'pli-teacher', 'text' => 'Docentes por departamento', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_alumnos_todos', 'url' => route('biblioteca.escuela.todos'),
         'text' => 'Alumnos', 'icon' => 'fa fa-user', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_alumnos', 'url' => route('biblioteca.escuela'),
        'icon' => 'pli-student-male', 'text' => 'Alumnos por escuela', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_libros', 'url' => route('biblioteca.libros'),
        'icon' => 'ti-book', 'text' => 'Materiales', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'biblioteca_libros_todos', 'url' => route('biblioteca.libros.todos'),
        'icon' => 'ti-book', 'text' => 'Materiales por escuela', 'is_title' => false])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Administración</li>
<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Procesos</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'semestre_index', 'url' => route('semestres.index'), 'text' => 'Apertura de semestre', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'actas_create', 'url' => route('actas.create'), 'text' => 'Validación de preactas', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'alumno_convalidaciones_index', 'url' => route('alumno.convalidaciones.index'), 'text' => 'Convalidaciones de alumnos', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'activar_horarios_index', 'url' => route('configuraciones.activar_horarios'), 'text' => 'Activar carga y horarios', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'lecturas_anuncios_index', 'url' => route('configuraciones.lecturas_anuncios'), 'text' => 'Lectura de anuncios', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'certificado_firmantes_index', 'url' => route('configuraciones.certificado_firmantes'), 'text' => 'Firmantes de certificados', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'documentos_normativa_index', 'url' => route('documentos_normativa.index'), 'text' => 'Documentos normativa', 'is_title' => false])
    </ul>
</li>
@if(user()->administrador_general())
    @include('layout.sidebar._sidebar_item', ['id' => 'semestre_index', 'icon'=> 'pli-tactic', 'url' => route('semestres.index'), 'text' => 'Auditorías', 'is_title' => true, 'strong' => true])

    <li>
        <a href="#">
            <i class="pli-tactic"></i>
            <span class="menu-title">Auditorías</span>
            <i class="arrow"></i>
        </a>
        <ul class="collapse">
            <li class="list-divider"></li>
            @include('layout.sidebar._sidebar_item', ['id' => 'actas_create', 'url' => route('actas.create'), 'text' => 'Validación de preactas', 'is_title' => false])
        </ul>
    </li>
@endif
<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Evaluaciones</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.evaluacion.index'), 'text' => 'Lista de evaluaciones', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'evaluaciones_progresos_index', 'url' => route('evaluaciones.progreso.index'), 'text' => 'Mis evaluaciones tomadas', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Supervisiones</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        {{--Formato S04--}}
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_index', 'url' => route('supervision.departamento.s04.index', user()->departamentos->first()), 'text' => 'Resumen S04', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s04_create', 'url' => route('supervision.departamento.s04.create', user()->departamentos->first()), 'text' => 'Supervisión S04', 'is_title' => true])

        {{--Formato S05--}} 
        @include('layout.sidebar._sidebar_item', [ 'id' => 'departamento_s05_index', 'url' => route('supervision.escuela.s05.index', user()->escuelas->first()), 'text' => 'Resumen S05', 'is_title' => true, ])
        @include('layout.sidebar._sidebar_item', ['id' => 'departamento_s05_create', 'url' => route('supervision.escuela.s05.create', user()->escuelas->first()), 'text' => 'Supervisión S05', 'is_title' => true])

        @include('layout.sidebar._sidebar_item', ['id' => 'supervision_asistencia_index', 'url' => route('supervision.asistencia.index'), 'text' => 'Supervisión docente', 'is_title' => true])
        @include('layout.sidebar._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s06.index'), 'text' => 'Formatos S06', 'is_title' => false])
        @include('layout.sidebar._sidebar_item', ['id' => 'supervisiones_s07index', 'url' => route('supervision.s07.index'), 'text' => 'Formatos S07', 'is_title' => false])
    </ul>
</li>
<li>
    <a href="#">
        <i class="ti-layout-accordion-list"></i>
        <span class="menu-title">Tablas generales</span>
        <i class="arrow"></i>
    </a>
    <ul class="collapse">
        @include('layout.sidebar._sidebar_item', ['id' => 'semestre_index', 'url' => route('semestres.index'), 'text' => 'Semestres', 'is_title' => false])
    </ul>
</li>

<li class="list-divider"></li>
<li class="list-header">Autenticación y Seguridad</li>
{{--Usuarios--}}
@include('layout.sidebar._sidebar_item', ['id' => 'user_index', 'url' => route('user.index'), 'icon' => 'fa fa-group', 'text' => 'Usuarios', 'is_title' => true])
{{--Roles--}}
@include('layout.sidebar._sidebar_item', ['id' => 'role_index', 'url' => route('rol.index'), 'icon' => 'ti-id-badge', 'text' => 'Roles', 'is_title' => true])
{{--Permisos--}}
@include('layout.sidebar._sidebar_item', ['id' => 'permiso_index', 'url' => route('permiso.index'), 'icon' => 'ti-layout-grid2-thumb', 'text' => 'Permisos', 'is_title' => true])
