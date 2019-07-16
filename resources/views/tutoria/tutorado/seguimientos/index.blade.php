@extends('layouts.tutoria.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Ficha de seguimiento de tutoría por sesión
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
            <q-btn color="primary" label="Agregar seguimiento" type="a" icon="add"
                   href="{{route('tutoria.tutorado.seguimientos.create', [$tutorado])}}"></q-btn>
        </div>
        @if($tutorado->seguimientos->count()>0)
            <div class="col-md-6 col-xs-12">
                <q-list bordered class="bg-white rounded-borders">
                    <q-item-label header>Seguimientos de tutoría</q-item-label>
                    @foreach($tutorado->seguimientos as $seguimiento)
                        <q-item clickable>
                            <q-item-section avatar>
                                <q-avatar size="30px" color="primary" text-color="white">{{$seguimiento->numero_sesion}}
                                    <q-tooltip>Número de
                                        sesión: {{$seguimiento->numero_sesion}}</q-tooltip>
                                </q-avatar>
                            </q-item-section>
                            <q-item-section>
                                <q-item-label>Fecha de creación</q-item-label>
                                <q-item-label
                                        caption>{{--\Carbon\Carbon::parse($seguimiento->created_at)->format('d/m/Y')--}}</q-item-label>
                            </q-item-section>
                            @if($seguimiento->derivado_bienestar)
                                <q-item-section side>
                                    <q-avatar size="25px" square text-color="white" color="teal-14">B
                                        <q-tooltip>Derivado a bienestar</q-tooltip>
                                    </q-avatar>
                                </q-item-section>
                            @else
                                <q-item-section side>
                                    <q-avatar size="25px" square text-color="white" color="grey-11">B
                                        <q-tooltip>No derivado a bienestar</q-tooltip>
                                    </q-avatar>
                                </q-item-section>
                            @endif
                            @if($seguimiento->derivado_director_escuela)
                                <q-item-section side>
                                    <q-avatar size="25px" square text-color="white" color="purple-14">D
                                        <q-tooltip>Derivado a dirección de escuela</q-tooltip>
                                    </q-avatar>
                                </q-item-section>
                            @else
                                <q-item-section side>
                                    <q-avatar size="25px" square text-color="white" color="grey-11">D
                                        <q-tooltip>No derivado a dirección de escuela</q-tooltip>
                                    </q-avatar>
                                </q-item-section>
                            @endif
                            <q-item-section top side>
                                <div class="text-grey-8 q-gutter-xs">
                                    <q-btn flat dense round icon="pageview" type="a"
                                           href="/tutoria/tutorado/{{$tutorado->id}}/seguimientos/{{$seguimiento->id}}">
                                        <q-tooltip>Ver</q-tooltip>
                                    </q-btn>
                                    <q-btn flat dense round icon="print" type="a"
                                           href="/tutoria/tutorado/{{$tutorado->id}}/seguimientos/{{$seguimiento->id}}?pdf=1">
                                        <q-tooltip>Imprimir</q-tooltip>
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
                No se han encontrado seguimientos para ese alumno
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