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
        <div class="panel panel-bordered-primary" id="app">

            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{route('trabajador.encuesta.print', [$trabajador->Trabajador, $semestre->Semestre])}}"
                           class="btn btn-rounded btn-bordered-primary btn-hover-primary" target="_blank">
                            <i class="fa fa-print"></i> Imprimir
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row">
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
                                <th>Objetividad</th>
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
                                    <td class="text-center">{{round($curso->promedio,2)}}</td>
                                    <td class="text-center">{{$curso->descripcion}}</td>
                                    <td class="text-center">{{utf8_encode($curso->objetividad)}}</td>
                                    <td class="text-center">
                                        <form action="{{route('trabajador.encuesta.show', $trabajador->Trabajador)}}" method="POST" style="display: inline">
                                            {{csrf_field()}}

                                            <button type="submit" class="btn btn-mint btn-xs"
                                                    value="{{json_encode($curso)}}" name="curso">Ver detalles
                                            </button>
                                        </form>
                                        <form action="{{route('trabajador.encuesta.show', $trabajador->Trabajador)}}" method="POST" style="display: inline" target="_blank">
                                            {{csrf_field()}}

                                            <input type="hidden" name="pdf" value="true">
                                            <input type="hidden"  value="{{json_encode($curso)}}" name="curso">

                                            <button type="submit" class="btn btn-mint btn-xs btn-icon fa fa-file-pdf-o"
                                                    title="Ver en pdf">
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
                <hr>
                @if($cursos->sum('totalalumnosencuesta')>0)
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="text-justify">
                                El docente {{utf8_encode($trabajador->NombreCompleto)}} obtuvo en el
                                semestre {{$semestre->Semestre}} el calificativo promedio
                                de <b>{{round($cursos->sum('ponderacion')/$cursos->sum('totalalumnosencuesta'),2)}}</b>,
                                lo cual
                                indica un
                                resultado de <b>{{$calificacion}}</b> según especificado a continuación.
                            </h4>
                        </div>
                    </div>
                @endif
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