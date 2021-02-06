@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Matrícula en materias paralelas</h1>
    <p class="text-light">{{$escuela->nombre}}</p>
@endsection
@section('content')
    <div class="panel panel-bordered-primary" id="app">
        <div class="panel-heading">
            <h3 class="panel-title">Estudiantes que pueden llevar materias paralelas</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <h5>Filtros</h5>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="escuela" class="control-label text-bold">Escuela</label>
                        <select v-model="escuela_id" id="escuela" class="form-control">
                            @foreach($escuelas as $esc)
                                <option value="{{$esc->id}}">{{$esc->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label><br>
                    <a :href="'/escuela/'+escuela_id+'/paralelos'" class="btn btn-primary btn-labeled fa fa-hand-o-up">
                        Seleccionar
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-condensed" style="font-size: 12px;">
                        <thead>
                        <tr>
                            <th>Código</th>
                            <th>Alumno</th>
                            <th width="10%">Es regular</th>
                            <th>Creditos restantes</th>
                            <th>Descripción</th>
                            <th width="10%">Tiene paralelos</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($alumnos as $alumno)
                            <tr>
                                <td class="text-center">{{$alumno->codigo}}</td>
                                <td>{{$alumno->nombre_completo}}</td>
                                <td class="text-center">
                                    @if($alumno->es_regular)
                                        <span class="label label-success">Sí</span>
                                    @else
                                        <span class="label label-danger">No</span>
                                    @endif
                                </td>
                                <td class="text-right">{{$alumno->creditos_restantes>=0?$alumno->creditos_restantes:0}}</td>
                                <td>{{$alumno->descripcion}}</td>
                                <td class="text-center">
                                    @if($alumno->tiene_paralelos)
                                        <span class="label label-success">Sí</span>
                                    @else
                                        <span class="label label-danger">No</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{route('escuela.paralelos.edit', [$escuela->id,$alumno->codigo])}}"
                                       class="btn btn-xs btn-bordered-mint btn-hover-mint">
                                       <i class="psi-cursor-select"></i> Registrar paralelos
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
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                solo_activo: 1
            }
        });
    </script>
@endsection