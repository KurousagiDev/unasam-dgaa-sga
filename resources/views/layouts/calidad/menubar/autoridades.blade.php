<q-item-label header>Medición directa</q-item-label>

@include('layouts.calidad.menubar._list_item', ['title' => 'Resultados', 'icon' => 'fact_check', 'route' => '/calidad/modulos/resultados', 'id' => 'resultados_index'])
@include('layouts.calidad.menubar._list_item', ['title' => 'Criterios', 'icon' => 'list', 'route' => '/calidad/modulos/criterios', 'id' => 'criterios_index'])
@include('layouts.calidad.menubar._list_item', ['title' => 'Escalas', 'icon' => 'trending_up', 'route' => '/calidad/modulos/escalas', 'id' => 'escalas_index'])


<q-item-label header>Medición indirecta</q-item-label>

@include('layouts.calidad.menubar._list_item', ['title' => 'Preguntas', 'icon' => 'help_outline', 'route' => '/calidad/modulos/preguntas', 'id' => 'preguntas_index'])


<q-item-label header>Procesos</q-item-label>

@include('layouts.calidad.menubar._list_item', ['title' => 'Cursos CAPSTONE', 'icon' => 'assessment', 'route' => '/calidad/modulos/capstone', 'id' => 'capstone_index'])
@include('layouts.calidad.menubar._list_item', ['title' => 'Medición del resultado', 'icon' => 'assignment_turned_in', 'route' => '/calidad/modulos/evaluacion/detalle/verificacion', 'id' => 'evaluacion_verificacion_index'])
@include('layouts.calidad.menubar._list_item', ['title' => 'Encuesta indirecta', 'icon' => 'quiz', 'route' => '/calidad/modulos/evaluacion/detalle/indirecta', 'id' => 'evaluacion_indirecta_index'])


<q-item-label header>Reportes</q-item-label>
@include('layouts.calidad.menubar._list_item', ['title' => 'Evaluación', 'icon' => 'account_tree', 'route' => '/calidad/modulos/evaluacion', 'id' => 'evaluacion_index'])
@include('layouts.calidad.menubar._list_item', ['title' => 'Resumen', 'icon' => 'summarize', 'route' => '/calidad/modulos/evaluacion/detalle/resumen', 'id' => 'evaluacion_resumen_index'])
