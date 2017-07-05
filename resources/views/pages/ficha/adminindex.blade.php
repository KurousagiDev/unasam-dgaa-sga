@extends('layout.principal')
@section('pagetitle', 'Fichas socioeconómicas')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Lista general de fichas</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12" id="ficha_index">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Fichas</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            {{--   <div class="form-group">
                                   <label for="semestre" class="control-label">Semestre</label>
                                   <select class="form-control" id="semestre" v-model="semestre_activo"
                                           v-on:change="changeSemestre(semestre_activo)">
                                       <option v-for="semestre in semestres | orderBy 'Semestre' -1"
                                               :value="semestre.Semestre">@{{ semestre.Semestre }}
                                       </option>
                                   </select>
                               </div>--}}
                        </div>
                    </div>
                    <div class="row table-responsive">
                        <table class="table table-bordered table-hover" id="fichas_table">
                            <thead>
                            <tr>
                                <th>Código</th>
                                <th>Alumno</th>
                                <th>Procedencia</th>
                                <th>Carga familiar</th>
                                <th>Situación orfandad</th>
                                <th>Situación económica</th>
                                <th>Dependencia familiar</th>
                                <th>Pensión</th>
                                <th>Situación vivienda</th>
                                <th>Clase</th>
                                <th>Total</th>
                                <th>Registrado en</th>
                                <th>Control</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($fichas as $ficha)
                                <tr>
                                    <td>{{$ficha->alumno?$ficha->alumno->id:'--'}}</td>
                                    <td>{{$ficha->alumno?$ficha->alumno->NombreCompleto:'--'}}</td>
                                    <td>{{$ficha->resumen['procedencia']}}</td>
                                    <td>{{$ficha->resumen['carga']}}</td>
                                    <td>{{$ficha->resumen['orfandad']}}</td>
                                    <td>{{$ficha->resumen['economica']}}</td>
                                    <td>{{$ficha->resumen['dependencia']}}</td>
                                    <td>{{$ficha->resumen['pension']}}</td>
                                    <td>{{$ficha->resumen['vivienda']}}</td>
                                    <td>{{$ficha->clase}}</td>
                                    <td>{{$ficha->total}}</td>
                                    <td>{{$ficha->created_at}}</td>
                                    <td>
                                        <a href="{{route('alumno.ficha.show',[$ficha->alumno, $ficha] )}}"
                                           class="btn btn-info btn-xs btn-labeled fa fa-external-link">
                                            Ver ficha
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
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
@endsection
@section('js')
    <script>
        $(document).ready(function(){
            $('#fichas_table').DataTable();
        });
    </script>
@endsection