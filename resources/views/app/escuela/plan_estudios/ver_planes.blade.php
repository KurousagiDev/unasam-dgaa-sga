@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Seleccione la escuela para ver el plan de estudios actualizado</h1>
@endsection

@section('content')
    <div class="row" id="app">
        @foreach(user()->escuelas as $escuela)
            <div class="col-sm-4 col-md-4">
                <div class="panel pos-rel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">
                            {{$escuela->nombre}}
                        </h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <p><b>Currícula: </b>{{$escuela->curricula}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p>{{$escuela->curricula_nombre}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="pad-all">
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('verplan',$escuela->id)}}"
                                       class="btn btn-sm btn-bordered-mint btn-default btn-hover-info">
                                        <i class="ti-eye icon-lg icon-fw"></i>Ver plan</a>
                                    <a href="{{route('escuela.plan_estudios.index',$escuela->id)}}"
                                       class="btn btn-sm btn-mint btn-hover-info">
                                        <i class="pli-pen icon-lg icon-fw"></i>Modificar plan</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!---------------------------------->
            </div>
        @endforeach
    </div>
@endsection