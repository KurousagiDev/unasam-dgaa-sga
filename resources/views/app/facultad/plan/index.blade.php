@extends('layout.principal')

{{--Titulo--}}
@section('pagetitle','Planes de estudios ' )

@section('title')
    <h1 class="page-header text-overflow">Planes de estudios - {{$facultad->nombre}}  </h1>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-primary panel-bordered-primary" id="app">

                <div class="collapse-in panel-overlay-wrap">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Escuelas Profesionales</h4>
                                <ul class="pagination mar-no">
                                    @foreach ($Escuelas as $escuela)

                                        <a target="_blank"
                                           href="{{route('verplan',[$escuela->id])}}"
                                           class="list-group-item">
                                            <div class="media-left pos-rel">
                                                <div class="icon-wrap icon-wrap-sm icon-circle bg-info">
                                                    <i class="pli pli-letter-open"></i>
                                                </div>
                                            </div>
                                            <div class="media-body">
                                                <p class="mar-no">{{$escuela->nombre}}</p>
                                                <small class="text-muted">Ver plan de estudios</small>
                                            </div>
                                            <br>
                                        </a>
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

