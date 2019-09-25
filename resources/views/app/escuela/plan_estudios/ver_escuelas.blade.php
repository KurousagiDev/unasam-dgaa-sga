@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Seleccione la escuela para ver la(s) observacion(es) de la OGCU</h1>
@endsection

@section('content')
    <div class="row" id="app">
        @foreach(user()->escuelas as $escuela)
            <div class="col-sm-4 col-md-4">
                <div class="panel pos-rel panel-bordered-primary">
                    <div class="pad-all">
                        <div class="text-center pad-to">
                            <div class="row">
                                <div class="btn-group">
                                    <a href="{{route('escuela.plan_estudios.index',$escuela->id)}}"
                                       class="btn btn-sm btn-default btn-hover-info">
                                        <i class="ti-eye icon-lg icon-fw"></i>{{$escuela->nombre}}</a>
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