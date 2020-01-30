@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Informes del docente tutor
            <div class="text-subtitle2 text-weight-light">
                {{utf8_encode($tutorado->alumno->NombreCompleto)}}, {{$tutorado->tutor->semestre}}
            </div>
        </q-toolbar-title>
    </div>
    <q-space></q-space>
    <q-btn icon="print" flat dense></q-btn>
@endsection
@section('content')
    <div class="row q-gutter-md">
        <div class="col-md-8 col-xs-12">
            <q-btn color="primary" label="Agregar informe" type="a" icon="add"
                   href="{{route('tutoria.tutorado.informes.create', [$tutorado])}}"></q-btn>
        </div>
        @if($tutorado->informes->count()>0)
            <div class="col-md-6 col-xs-12">
                <q-list bordered class="bg-white rounded-borders">
                    <q-item-label header>Informes</q-item-label>
                    @foreach($tutorado->informes as $informe)
                        <q-item clickable>
                            <q-item-section avatar>
                                <q-avatar icon="assignment" color="grey" text-color="white"/>
                            </q-item-section>
                            <q-item-section>
                                <q-item-label>Fecha de creación</q-item-label>
                                <q-item-label
                                        caption>{{--\Carbon\Carbon::parse($informe->created_at)->format('d/m/Y')--}}</q-item-label>
                            </q-item-section>
                            <q-item-section top side>
                                <div class="text-grey-8 q-gutter-xs">
                                    <q-btn flat dense round icon="pageview" type="a"
                                           href="/tutoria/tutorado/{{$tutorado->id}}/informes/{{$informe->id}}">
                                        <q-tooltip>Ver</q-tooltip>
                                    </q-btn>
                                    <q-btn flat dense round icon="edit">
                                        <q-tooltip>Modificar</q-tooltip>
                                    </q-btn>
                                </div>
                            </q-item-section>
                        </q-item>
                    @endforeach
                </q-list>
            </div>
        @else
            <q-banner class="bg-grey-3">
                <template v-slot:avatar>
                    <q-icon name="highlight_off" color="primary"/>
                </template>
                No se han encontrado informes para ese alumno
            </q-banner>
        @endif
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app"
        })
    </script>
@endsection