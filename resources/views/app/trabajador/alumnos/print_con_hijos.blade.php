@extends('print.layout')

@section('title', 'Lista de Matriculados - ' . $curso_programado->datoscurso->Nombre)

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
            <div class="col-xs-10">
                <h2>{{$escuela->nombre}}
                    <small>Ciclo: {{$curso_programado->datoscurso->Ciclo}}</small>
                </h2>
            </div>
            <div class="col-xs-2 pull-right">
                <div class="text-right">
                    {{Carbon::now()}}
                    <br>
                    {{user()->getId()}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h3>Curso: {{$curso_programado->datoscurso->Nombre}}
                    <small>Semestre: {{$curso_programado->Semestre}}</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-8">
                <h4>Docente:
                    <small>{{$trabajador->NombreCompleto}}</small>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4">
                <h4>Seccion: {{$curso_programado->Seccion}}</h4>
            </div>
            @if($tipo=='P')
                <div class="col-xs-4">
                    <h4>Grupo: {{$curso_programado->Grupo}}</h4>
                </div>
            @endif
        </div>
        <hr>
        <h3>Alumnos:</h3>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-bordered table-condensed" id="docentes_table"
                       style="width: 100%">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Código</th>
                        <th>Alumno</th>
                        <th>Correo</th>
                        <th>Vez</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos as $key=>$alumno)
                        <tr style="page-break-inside: avoid">
                            <td>{{$key+1}}</td>
                            <td>{{$alumno->Alumno}}</td>
                            <td>{{utf8_encode($alumno->NombreCompleto)}}</td>
                            <td>{{utf8_encode($alumno->correo_institucional)}}</td>
                            <td>{{$alumno->veces}}
                                @if(user()->administrador() && $alumno->veces <= 1)
                                    <i class="fa fa-check text-success"></i>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @foreach($hijos as $hijo)
        <div class="container break-before">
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
                <div class="col-xs-10">
                    <h2>{{$hijo->hijo->escuela->nombre}}
                        <small>Ciclo: {{$hijo->hijo->ciclo}}</small>
                    </h2>
                </div>
                <div class="col-xs-2 pull-right">
                    <div class="text-right">
                        {{Carbon::now()}}
                        <br>
                        {{user()->getId()}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-8">
                    <h3>Curso: {{$hijo->curso->nombre}}
                        <small>Semestre: {{$hijo->curso->semestre}}</small>
                    </h3>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-8">
                    <h4>Docente:
                        <small>{{$trabajador->NombreCompleto}}</small>
                    </h4>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-4">
                    <h4>Seccion: {{$hijo->hijo->seccion}}</h4>
                </div>
            </div>
            <hr>
            <h3>Alumnos:</h3>
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-condensed" id="docentes_table"
                           style="width: 100%">
                        <thead>
                        <tr>
                            <th>N°</th>
                            <th>Código</th>
                            <th>Alumno</th>
                            <th>Correo</th>
                            <th>Vez</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($hijo->alumnos as $key=>$a)
                            <tr style="page-break-inside: avoid">
                                <td>{{$key+1}}</td>
                                <td>{{$a->Alumno}}</td>
                                <td>{{utf8_encode($a->NombreCompleto)}}</td>
                                <td>{{utf8_encode($a->correo_institucional)}}</td>
                                <td>{{$a->veces}}
                                    @if(user()->administrador() && $a->veces <= 1)
                                        <i class="fa fa-check text-success"></i>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
    <div class="container break-before">
        <div class="row">
            <div class="col-md-12">
                <h4>Resumen</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h5>Curso padre</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-4 text-center">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Vez</th>
                        <th>Alumnos</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($alumnos->sortBy('veces')->groupBy('veces') as $index=>$alumno)
                        <tr>
                            <td>{{$index}}</td>
                            <td>{{$alumnos->whereLoose('veces', $index)->count()}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h5>Cursos hijo</h5>
            </div>
        </div>
        @foreach($hijos->chunk(3) as $grupo)
            <div class="row">
                @foreach($grupo as $hijo)
                <div class="col-xs-4 text-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Vez</th>
                            <th>Alumnos</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($hijo->alumnos->sortBy('veces')->groupBy('veces') as $index=>$a)
                            <tr>
                                <td>{{$index}}</td>
                                <td>{{$a->count()}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection
@section('css')
    <style>
        td, th, tr, table {
            border-color: #7f7f7f !important;
        }

        .break-before {
            page-break-before: always;
        }
    </style>
@endsection
