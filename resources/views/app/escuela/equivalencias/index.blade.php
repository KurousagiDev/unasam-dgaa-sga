@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Reporte de equivalencias - ' . $escuela->nombre)


{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Reporte de equivalencias
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <h5>Tipo de reporte</h5>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-xs-6 text-center">
                                <div class="form-group">
                                    <input type="radio" class="labelauty" v-model="tipo" value="simple" name="tipo"
                                           id="tipo1" data-labelauty="Equivalencias simples">
                                </div>
                            </div>
                            <div class="col-md-3 col-xs-6 text-center">
                                <div class="form-group">
                                    <input type="radio" class="labelauty" v-model="tipo" value="doble" name="tipo"
                                           id="tipo2" data-labelauty="Equivalencias dobles">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Currículas activas</h5>
                                <ul class="pagination mar-no">
                                    @foreach ($planes->whereLoose('Activo', 1) as $plan)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/equivalencias/{{$plan->Curricula}}?tipo='+tipo"
                                               target="_blank">
                                                {{trim($plan->Curricula)}}
                                                @if (!$plan->antiguo)
                                                    - Reciente
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Currículas no activas</h5>
                                <ul class="pagination mar-no">
                                    @foreach ($planes->whereLoose('Activo', 0) as $plan)
                                        <li>
                                            <a :href="'/escuela/{{$escuela->id}}/equivalencias/{{$plan->Curricula}}?tipo='+tipo"
                                               target="_blank">
                                                {{trim($plan->Curricula)}}
                                                @if ($plan->antiguo)
                                                    - Anterior
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('containerclass','aside-bright aside-in')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <div class="list-group bg-trans">
        @foreach($escuelas as $escuela)
            <a href="{{route('escuela.plancurricular.index', $escuela)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$escuela->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$escuela->nombre}}</p>
                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb, .title {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')
    <script>
        $('#escuela_equivalencias_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                tipo: 'simple'
            },
            ready: function(){

            }
        });
    </script>
@endsection