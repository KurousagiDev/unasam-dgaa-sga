@extends('print.layout')
@section('title', 'Resultado de mis encuestas - ' . $trabajador->NombreCompleto)

{{--Content--}}
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Vicerrectorado académico <br>
                    <small> Oficina General de Estudios</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h2>Resultados de las encuestas
                    <small>{{$semestre->Semestre}}</small>
                </h2>
            </div>
            <div class="col-xs-4 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h3>{{$trabajador->departamento->nombre}}</h3>
            </div>
        </div>
        <hr>
        <div class="row" style="padding-top: 100px">

        </div>
        @if($cursos->sum('totalalumnosencuesta')>0)

            <div class="row">
                <div class="row">
                    <h3 class="text-center">
                        Resultados de las encuestas
                        <small>{{$semestre->Semestre}}</small>
                    </h3>
                </div>
                <div class="col-xs-8 col-xs-offset-2">
                    <h4 class="text-justify">
                        El docente {{utf8_encode($trabajador->NombreCompleto)}}, adscrito en el departamento
                        académico {{$trabajador->departamento->nombre}}, en el proceso de encuesta académica estudiantil en el
                        semestre {{$semestre->Semestre}} obtuvo el calificativo
                        de <b>{{round($cursos->sum('ponderacion')/$cursos->sum('totalalumnosencuesta'),2)}}</b>, lo cual
                        indica un
                        resultado de <b>{{$calificacion}}</b> según especificado a continuación.
                    </h4>
                </div>
            </div>
            <hr>
            <div class="row">
                <h3>Cursos</h3>
            </div>
            <div class="row">
                <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                       style="width: 100%">
                    <thead>
                    <tr>
                        <th class="text-center">Código</th>
                        <th class="text-center">Curso</th>
                        <th class="text-center">Escuela</th>
                        <th class="text-center">Secc.</th>
                        <th class="text-center">Créd.</th>
                        <th class="text-center">Mat.</th>
                        <th class="text-center">Enc.</th>
                        <th class="text-center">Promedio</th>
                        <th class="text-center">Resultado</th>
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
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row" style="padding-top: 250px">

            </div>
        @endif
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            border-color: #7f7f7f !important;
        }

        .row {
            page-break-inside: avoid !important;
        }

        .container {
            page-break-inside: avoid !important;
        }
    </style>
@endsection
@section('js')

@endsection
