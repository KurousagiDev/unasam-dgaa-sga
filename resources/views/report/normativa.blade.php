@extends('layout.clean')
@section('form')
    <div class="cls-content" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel">
                <div class="panel-body">
                    <h3 class="pad-btm">Normatividad vigente</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="text-thin">Cronograma {{ $semestre }}</h4>
                            <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                VER CRONOGRAMA ADECUADO</a>
                        </div>
                        <div class="col-md-6">
                            <h4 class="text-thin">Directiva {{ $semestre }}</h4>
                            <a href="/res/cronogramas/directiva_{{ $semestre }}.pdf"
                               target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                VER DIRECTIVA</a>
                        </div>
                    </div>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">Reglamento de programación y control de las actividades
                                académicas</h4>

                            <div class="btn-group dropdown">
                                <a href="/manual/reglamento_programacion.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    VER REGLAMENTO</a>
                                <button class="btn btn-bordered-primary btn-hover-primary  bord-no dropdown-toggle dropdown-toggle-icon"
                                        data-toggle="dropdown" type="button">
                                    <i class="dropdown-caret"></i>Modificatorias
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a href="/res/resoluciones/RCU-263-481.pdf">RCU 263, 304 y 484</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="text-thin">Protocolos de Seguridad <br> de Laboratorios</h4>
                            <div class="btn-group dropdown">
                                <a href="/res/protocolos_seguridad_laboratorios.rar" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR PROTOCOLOS</a>
                                <button class="btn btn-bordered-primary btn-hover-primary  bord-no dropdown-toggle dropdown-toggle-icon"
                                        data-toggle="dropdown" type="button">
                                    <i class="dropdown-caret"></i>Específicos
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a href="/res/protocolos/FC.rar">Facultad de Ciencias</a></li>
                                    <li><a href="/res/protocolos/FCA.rar">Facultad de Ciencias Agrarias</a></li>
                                    <li><a href="/res/protocolos/FCAM.rar">Facultad de Ciencias del Ambiente</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">
                                Protocolo de la gestión académica operativa para el retorno gradual a la presencialidad y/o semipresencialidad sel servicio educativo
                             </h4>

                            <div class="btn-group dropdown">
                                <a href="/manual/reglamento_semipresencialidad.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    VER REGLAMENTO</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="text-thin">Reglamento General de tutoría universitaria</h4>
                            <div class="btn-group dropdown">
                                <a href="/manual/reglamento_tutoria.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR PROTOCOLOS</a>
                            </div>
                        </div>
                    </div>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">Reglamento de gestión documentaria académica</h4>

                            <a href="/res/manuales/manual_gestion_documentaria.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                VER REGLAMENTO</a>
                        </div>
                    </div>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">Reglamento de gestión de sílabos por competencias</h4>

                            <a href="/res/reglamentos/gestion_silabos.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                VER REGLAMENTO</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row mar-top">
                        <div class="col-md-12">
                            <h4>Otras normativas</h4>
                            <a href="http://licenciamiento.unasam.edu.pe/" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled fa fa-external-link">
                                IR A REPORTES
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        .cls-header {
            background-color: rgba(0, 0, 0, 0.45) !important;
        }

        .bg-img {
            opacity: 0.95 !important;
        }
    </style>
@endsection
@section('js')
@endsection
