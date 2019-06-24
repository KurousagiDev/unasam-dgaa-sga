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
                <q-btn flat label="Volver al sga" type="a" href="/" icon="keyboard_return" size="sm"></q-btn>
            </q-card-actions>
        </q-card>
        <q-list>
            @if (guard()=='alumno')
                @include('layouts.tutoria.menubar.alumnos')
            @endif
            @if (guard()=='docente')
                @include('layouts.tutoria.menubar.docentes')
            @endif
            @if (guard()=='admin')
                @include('layouts.tutoria.menubar.administradores')
            @endif
        </q-list>
    </q-scroll-area>
</q-drawer>
