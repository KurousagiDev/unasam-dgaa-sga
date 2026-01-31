<q-drawer v-model="leftDrawerOpen" bordered :width="265">
    <q-scroll-area class="fit">
        <q-card class="q-pa-none q-ma-none" flat>
            <q-card-section class="text-center">
                <q-avatar>
                    <q-img src="/images/av3.png"></q-img>
                </q-avatar>
            </q-card-section>
            <q-card-section class="text-center">
                <div class="text-body2">{{user()->NombreCompleto}}</div>
                @if (guard()=='alumno')
                    <div class="text-caption text-weight-light">{{user()->escuela->nombre}}</div>
                @endif
                @if (guard()=='docente')
                    <div class="text-caption text-weight-light">{{user()->departamento->nombre}}</div>
                @endif
            </q-card-section>
            <q-card-actions align="center">
                <q-btn flat label="Volver al sga" type="a" href="/alumno" icon="keyboard_return" size="sm"></q-btn>
            </q-card-actions>
        </q-card>
        <q-list>
            @if (guard()=='admin')
                <q-item-label header>Actas</q-item-label>
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Impresión de actas','icon' => 'list', 'route' => '/certificaciones/escuelas/actas'])
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Configuración','icon' => 'settings', 'route' => '/certificaciones/escuelas/actas/configuracion'])
                <q-item-label header>Pregrado</q-item-label>
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Certificados emitidos','icon' => 'list', 'route' => '/certificaciones'])
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Emisión de certificados','icon' => 'mdi-karate', 'route' => '/certificaciones/alumnos'])
                <q-item-label header>Posgrado</q-item-label>
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Certificados emitidos','icon' => 'list', 'route' => '/certificaciones/posgrado'])
                @include('layouts.tutoria.menubar._list_item', ['title' => 'Emisión de certificados','icon' => 'mdi-karate', 'route' => '/certificaciones/posgrado/buscar'])
                    
                @if(user()->administrador())
                    <q-item-label header>Nuevo proceso</q-item-label>
                    @include('layouts.tutoria.menubar._list_item', ['title' => 'Solicitudes de certificados', 'caption' => 'Inicio de solicitudes para el alumno', 'icon' => 'edit', 'route' => route('certificados.certificaciones.alumno.solicitudes.index', ['102.2502.061'])])
                    @include('layouts.tutoria.menubar._list_item', ['title' => 'Consolidado de Notas', 'caption' => 'Emisión de consolidados - Director de Escuela', 'icon' => 'description', 'route' => route('certificados.escuela.consolidados.index', ['25'])])
                
                    @include('layouts.tutoria.menubar._list_item', ['title' => 'Biblioteca', 'caption' => 'Emisión de no adeudo de biblioteca - Director de Escuela', 'icon' => 'description', 'route' => route('certificados.escuela.biblioteca.index', ['25'])])
                @endif
            @endif
            <q-item-label header>Acciones</q-item-label>
            @include('layouts.tutoria.menubar._list_item', ['title' => 'Salir','icon' => 'logout', 'route' => '/logout'])

        </q-list>
    </q-scroll-area>
</q-drawer>
