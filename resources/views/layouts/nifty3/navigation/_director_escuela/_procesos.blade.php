
<div class="mainnav__categoriy py-3">
    <h6 class="mainnav__caption mt-0 px-3 fw-bold">Procesos</h6>
    <ul id="mainnav-menu" class="mainnav__menu nav flex-column">
        @include('layouts.nifty3.navigation._sidebar_item', ['active' => user()->can('solicitar_curso_semestre', [user()->escuelas->first(), semestre_adelanto()]), 'id' => 'cursos_virtuales_index', 'url' => route('escuela.virtuales.index', [user()->escuelas->first()]),'icon' => 'pli-teacher', 'text' => 'Solicitud de cursos'])


        @include('layouts.nifty3.navigation._sidebar_item', ['active' => user()->can('solicitar_requerimiento_materia', [user()->escuelas->first(), semestre_adelanto()]), 'id' => 'escuela_requerimientos_index', 'url' => route('escuela.requerimientos.index', [user()->escuelas->first(),'semestre'=> semestre_adelanto()]), 'icon' => 'pli-gowalla', 'text' => 'Requerimiento de cursos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_horario_index', 'url' => route('escuela.horario.index', user()->escuelas->first()), 'icon' => 'pli-calendar','text' => 'Elaboración de horarios'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_cambio_grupos_index', 'url' => route('escuela.cambio_grupos.index', user()->escuelas->first()),'icon' => 'pli-id-card', 'text' => 'Cambio de grupos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_matricula.index', user()->escuelas->first()), 'icon' => 'pli-check-2','text' => 'Validación de matrículas'])
        
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_silabo_validacion_index', 'url' => route('escuela.validacion_silabo.index', user()->escuelas->first()), 'icon' => 'pli-check','text' => 'Validación de sílabos'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'escuela_habilitar_formulas_index', 'url' => route('escuela.habilitar_formulas.index', user()->escuelas->first()), 'icon' => 'pli-unlock','text' => 'Habilitar fórmulas vencidas'])
        @include('layouts.nifty3.navigation._sidebar_item', ['id' => 'plan_estudios_plan_index', 'url' => route('plan_estudios.plan.index'), 'icon' => 'pli-book','text' => 'Planes de estudios', 'new' => false])
        
    </ul>
</div>
