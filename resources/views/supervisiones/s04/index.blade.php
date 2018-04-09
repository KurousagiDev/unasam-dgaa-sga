@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <div class="row">
        <div class="col-md-9">
            <h1 class="page-header text-overflow">Formato de supervisión S04
                <small>Formato de control de avance académico y asistencia a clases</small>
                </h1>
        </div>
        <div class="col-md-3">
            <br>
            <a href="{{route('supervision.s04.create')}}" class="btn btn-success btn-labeled fa fa-plus pull-right">Registrar
                supervisión</a>
        </div>
    </div>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row">
        @foreach($supervisiones as $supervision)
            <div class="col-md-3">
                <div class="panel panel-info panel-colorful text-center">
                    <div class="panel-body">
                        <div class="row pad-top">
                            <div class="col-xs-6">
                                <i class="icon-3x icon-fw">N°0{{$supervision->numero}}</i>
                            </div>
                            <div class="col-xs-6">
                                <p>Semestre</p>

                                <p class="text-2x">{{$supervision->semestre}}</p>

                            </div>
                        </div>
                        <hr class="mar-ver">

                        <h4 class="text-light mar-no pad-top">Formato S07</h4>

                        <p>{{$supervision->asignaturas_supervisadas}} / {{$supervision->asignaturas_programadas}} <br>
                            Asignaturas supervisadas</p>
                        <hr class="mar-ver">
                        <div class="row">
                            <div class="col-xs-4">
                                <a class="btn btn-hover-info" href="{{route('supervision.s07.show', $supervision)}}">
                                    <i class="ti-agenda icon-2x" width="32" height="32"></i>

                                    <p class="text-sm text-semibold mar-no">Ver</p>
                                </a>

                            </div>
                            <div class="col-xs-4">
                                <a class="btn btn-hover-info" href="{{route('supervision.s07.edit', $supervision)}}">
                                    <i class="ti-pencil-alt icon-2x" width="32" height="32"></i>

                                    <p class="text-sm mar-no">Modificar</p>
                                </a>
                            </div>
                            <div class="col-xs-4">
                                <form action="{{route('supervision.s07.destroy', $supervision)}}" method="POST">
                                    {{csrf_field()}}
                                    {{method_field('DELETE')}}
                                    <button class="btn btn-hover-info">
                                        <i class="ti-trash icon-2x" width="32" height="32"></i>

                                        <p class="text-sm mar-no">Eliminar</p>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        .breadcrumb {
            padding: 0;
            margin: 0;
        }
    </style>
@endsection
@section('js')

@endsection
