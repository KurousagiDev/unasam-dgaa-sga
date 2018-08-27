@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Disponibilidad de horarios</h1>
    <p class="text-light">{{utf8_encode($trabajador->NombreCompleto)}}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Semestres</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed">
                                <thead>
                                <tr>
                                    <th>Semestre</th>
                                    <th>Configurar</th>
                                    <th>Ver</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($semestres as $semestre)
                                    <tr>
                                        <td>{{$semestre->Semestre}}</td>
                                        <td>
                                            <a class="btn btn-default btn-hover-primary btn-labeled fa fa-arrow-right btn-xs"
                                               href="{{route('trabajador.horario_disponible.edit', [$trabajador->Trabajador, $semestre->Semestre])}}">
                                                Configurar
                                            </a>
                                        </td>
                                        <td>
                                            <a class="btn btn-default btn-hover-primary btn-labeled fa fa-id-card-o btn-xs"
                                               href="{{route('trabajador.horario_disponible.show', [$trabajador->Trabajador, $semestre->Semestre])}}">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{$semestres->render()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection