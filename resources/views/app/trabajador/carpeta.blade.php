@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Carpeta digital docente</h1>
    <p class="text-light">Semestre {{ $semestre->Semestre }}</p>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary panel-primary">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_frase_md.png') }}"
                                 width="200px" height="50px" alt="Unasam">
                        </div>
                        <div class="col-md-4 text-center">
                            <h5 class="text-center">Vicerrectorado académico <br>
                                <small> Oficina General de Estudios</small>
                            </h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('/images/logo_ogevl_md.png') }}"
                                 width="150px" height="50px" alt="Unasam">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h3>Misión</h3>
                            <p>Formar Profesionales líderes y emprendedores con valores éticos, comprometidos con el
                                desarrollo sostenible de la región a través de la investigación con responsabilidad
                                social.</p>
                        </div>
                        <div class="col-md-6 text-center">
                            <h3>Visión</h3>
                            <p>Ser reconocidos nacional e internacionalmente por la calidad en la formación profesional
                                científica, tecnológica y humanística.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h4>Carga</h4>
                        </div>
                        <div class="col-md-6 text-center">
                            <h4>Horario</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <p>Puede encontrar su carga académica de este semestre en el siguiente enlace: </p>
                            <a href="{{ route('trabajador.carga.show', [$trabajador->Trabajador, $semestre->Semestre]) }}"
                               class="btn btn-bordered-primary btn-hover-primary bord-no">CARGA DOCENTE</a>
                        </div>
                        <div class="col-md-6 text-center">
                            <p>Puede encontrar su horario de clases de este semestre en el siguiente enlace: </p>
                            <a href="{{ route('trabajador.horario.show', [$trabajador->Trabajador, $semestre->Semestre]) }}"
                               class="btn btn-bordered-primary btn-hover-primary bord-no">HORARIO DOCENTE</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <h4>Legajo docente</h4>
                        </div>
                        <div class="col-md-6 text-center">
                            <h4>Plan de acción semanal</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <p>Consolidado de sus datos personales, grados, títulos y otra información a lo largo de los semestres.</p>
                            <a href="{{ route('trabajador.docente.index', [$trabajador->Trabajador]) }}"
                               class="btn btn-bordered-primary btn-hover-primary bord-no">LEGAJO DOCENTE</a>
                        </div>
                        <div class="col-md-6 text-center">
                            <p>Su declaración de actividades semanales. Puede revisarlo en el siguiente vínculo</p>
                            @if ($trabajador->actividad_semestral()->first())
                                <a href="{{ route('trabajador.actividad_semestral.show', [$trabajador->Trabajador, 'actividad_semestral' => $trabajador->actividad_semestral()->first()->id]) }}"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no">PLAN DE ACCIÓN SEMANAL</a>
                            @else
                                <p class="text-danger">No ingresado</p>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h4>Sílabos</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <div class="list-group">
                                @foreach ($silabos as $silabo)
                                    <a href="{{ $silabo->tiene_competencias ? '/trabajador/' . $trabajador->Trabajador . '/silabo_competencias/' . $silabo->curso_programado_id : '#' }}"
                                       class="list-group-item">
                                        @if ($silabo->tiene_competencias)
                                            <div class="badge badge-success">
                                                <i class="fa fa-check"></i> Competencias
                                            </div>
                                        @endif
                                        @if ($silabo->tiene_silabo && !$silabo->tiene_competencias)
                                            <div class="badge badge-info">
                                                <i class="fa fa-check"></i> Objetivos
                                            </div>
                                        @endif
                                        @if (!$silabo->tiene_silabo && !$silabo->tiene_competencias)
                                            <div class="badge badge-danger">
                                                <i class="fa fa-remove"></i> No registrado
                                            </div>
                                        @endif
                                        <h5 class="text-normal mar-no">
                                            {{ $silabo->curso->nombre }}
                                        </h5>
                                        <h6 class="text-thin">
                                            {{ $silabo->curso->escuela->nombre }}
                                        </h6>
                                        Seccion: {{ $silabo->seccion }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script></script>
@endsection
