@extends('layout.principal')
@section('pagetitle', 'Encuestas docentes')
@section('title')
    <h1 class="page-header text-overflow">Resultados de mis encuestas - {{$semestre->Semestre}} <br>
        <small>{{$trabajador->NombreCompleto}}</small>
    </h1>
@endsection
{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-colorful-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Mis encuestas</h3>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                           style="width: 100%">
                        <thead class="bg-gray-dark">
                        <tr>
                            <th>Código</th>
                            <th>Curso</th>
                            <th>Escuela</th>
                            <th>Secc.</th>
                            <th>Créd.</th>
                            <th>Mat.</th>
                            <th>Enc.</th>
                            <th>Promedio</th>
                            <th>Resultado</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cursos as $curso)
                            <tr>
                                <td>{{$curso->curricula." ".$curso->curso}}</td>
                                <td style="white-space: nowrap">{{$curso->nombrecurso}}</td>
                                <td style="white-space: nowrap">{{App\Escuela::where('escuela_id', $curso->escuela)->firstOrFail()->nombre}}</td>
                                <td class="text-center">{{$curso->seccion}}</td>
                                <td class="text-center">{{$curso->numerocreditos}}</td>
                                <td class="text-center">{{$curso->totalmatriculados}}</td>
                                <td class="text-center">{{$curso->totalalumnosencuesta}}</td>
                                <td class="text-center">{{$curso->promedio}}</td>
                                <td class="text-center">{{$curso->descripcion}}</td>
                                <td class="text-center">
                                    <form action="./" method="POST" style="display: inline">
                                        {{csrf_field()}}

                                        <button type="submit" class="btn btn-mint btn-xs"
                                                value="{{json_encode($curso)}}" name="curso">Ver detalles
                                        </button>
                                    </form>
                                    <form action="./" method="POST" style="display: inline" target="_blank">
                                        {{csrf_field()}}

                                        <input type="hidden" name="pdf" value="true">
                                        <button type="submit" class="btn btn-mint btn-xs btn-icon fa fa-file-pdf-o"
                                                title="Ver en pdf"
                                                value="{{json_encode($curso)}}" name="curso">
                                        </button>
                                    </form>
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
{{--Custom Imports--}}
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
@endsection