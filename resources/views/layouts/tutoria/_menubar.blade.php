<q-drawer v-model="leftDrawerOpen" bordered :width="265">
    <q-scroll-area class="fit">
        <q-list>
            <q-item-label header>Presidente del comité de tutoría</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])

            <q-item-label header>Docente tutor</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Tutorados','icon' => 'edit', 'route' => route('tutoria.trabajador.tutorados.index', ['ACO026'])])

            <q-item-label header>Estudiante</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Ficha de perfil','icon' => 'edit', 'route' => route('tutoria.alumno.ficha.create', ['102.2502.061'])])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Encuesta de satisfacción','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])

            <q-item-label header>Bienestar universitario</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Atenciones especializadas','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'edit', 'route' => route('tutoria.escuela.reportes.consolidado_alumno_curso', [user()->escuelas()->first()])])

            <q-item-label header>Supervisor del comité de tutoría</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Supervisión al docente tutor','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])

            <q-item-label header>Director de departamento</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Designación de tutores','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])])

            <q-item-label header>Director de escuela</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Asignación de tutores','icon' => 'edit', 'route' => route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Generación de constancias','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Monitoreo de sesiones','icon' => 'edit', 'route' => route('tutoria.escuela.monitoreo.index', [user()->escuelas()->first()])])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Encuestas de satisfacción','icon' => 'edit', 'route' => route('tutoria.departamento.tutores.index', [user()->departamentos()->first()]), 'new' => true])
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Reportes','icon' => 'edit', 'route' => route('tutoria.escuela.reportes.consolidado_alumno_curso', [user()->escuelas()->first()])])
        </q-list>
    </q-scroll-area>
</q-drawer>
