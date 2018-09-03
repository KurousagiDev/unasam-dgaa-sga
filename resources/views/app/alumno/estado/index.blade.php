@extends('layout.principal')

@section('title')
    <h1 class="page-header text-overflow">Estado del alumno</h1>
    <p class="text-light">{{$alumno->NombreCompleto}}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Semestres</h3>
                </div>
                <div class="panel-body table-responsive">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="panel {{$alumno->Activo?'panel-bordered-success':'panel-bordered-danger'}} media middle pad-all">
                                <div class="media-left">
                                    <a href="#" class="box-inline">
                                        <img alt="Foto de perfil" class="img-md img-circle"
                                             src="/res/fotos/{{$alumno->alumno}}.jpg"
                                             onerror="{{'this.src="'.asset("images/av".(!$alumno->Varon==1?'6':'1').".png".'"')}}"></a>
                                </div>
                                <div class="media-body">
                                    <p class="text-2x mar-no text-semibold text-main">  {{$alumno->Activo?'Activo':'No activo'}}</p>
                                    <p class="text-muted mar-no">Estado general del alumno</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <hr>
                    <table class="table table-condensed table-hover">
                        <thead>
                        <tr>
                            <th>Semestre</th>
                            <th>Puede matricularse</th>
                            <th>Tipo de matrícula</th>
                            <th>Semestre actual</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($alumno->estados as $estado)
                            <tr>
                                <td>{{ $estado->semestre }}</td>
                                <td>
                                    @if($estado->puede_matricularse)
                                        <span class="label label-success">Sí</span>
                                    @else
                                        <span class="label label-danger">No</span>
                                    @endif
                                </td>
                                <td>{{ucfirst($estado->tipo_matricula)}}</td>
                                <td>
                                    @if($estado->vigente)
                                        <span class="label label-success">Sí</span>
                                    @else
                                        <span class="label label-danger">No</span>
                                    @endif
                                </td>
                                <td>{{$estado->detalle_estado?$estado->detalle_estado->nombre:'--'}}</td>
                                <td>
                                    <a href="{{route('alumno.estado.edit', [$alumno->getId(), $estado->id])}}"
                                       class="btn btn-default btn-xs btn-hover-primary">
                                        <i class="pli-pen"></i> Modificar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection