@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Plan de estudios - ' . $escuela->nombre)

@section('title')
    <h1 class="page-header text-overflow">Plan de estudios {{$escuela->nombre}}</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-primary panel-bordered-primary" id="app">
                <div class="panel-heading">
                    <h3 class="panel-title">Planes de estudios
                        <small>{{$escuela->nombre}}</small>
                    </h3>
                </div>
                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Planes activos</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($planes->whereLoose('Activo', 1) as $plan)
                                        <li>
                                            <a href="/escuela/{{$escuela->id}}/plancurricular/{{$plan->Curricula}}"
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
                                <h4>Planes no activos</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($planes->whereLoose('Activo', 0) as $plan)
                                        <li>
                                            <a href="/escuela/{{$escuela->id}}/plancurricular/{{$plan->Curricula}}"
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
    <!--Family-->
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
@endsection
@section('js')
@endsection