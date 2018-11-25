@extends('layout.clean')
@section('form')
    <div class="cls-content" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel">
                <div class="panel-body">
                    <h3 class="pad-btm">Manuales</h3>
                    <div class="row text-left">
                        <div class="col-md-12">
                            <h4>
                                Sistema virtual de aprendizaje - SVA
                            </h4>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-md-6">
                            <p class="text-thin">
                                Manual de uso del SVA para los <b>docentes.</b>
                            </p>
                            <a href="/res/manuales/mv5_sistema_virtual_aprendizaje.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                <i class="fa fa-download"></i>&nbsp;&nbsp;Descargar manual</a>
                        </div>
                        <div class="col-md-6">
                            <p class="text-thin">
                                Manual de uso del SVA para los <b>estudiantes.</b>
                            </p>
                            <a href="/res/manuales/manual_sva_estudiantes.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                <i class="fa fa-download"></i>&nbsp;&nbsp;Descargar manual</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-left">
                        <div class="col-md-12">
                            <h4>
                                Sistema de gestión académica - SGA
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <p class="text-thin">
                                Manual de gestión <b>docente</b>
                            </p>
                            <a href="/res/manuales/mv2_sistema_informacion_docente.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                <i class="fa fa-download"></i>&nbsp;&nbsp;Descargar manual</a>
                        </div>
                        <div class="col-md-6">
                            <p class="text-thin">
                                Manual del proceso de matrícula para los <b>estudiantes.</b>
                            </p>
                            <a href="/res/manuales/mv3_sistema_informacion_matricula.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                <i class="fa fa-download"></i>&nbsp;&nbsp;Descargar manual</a>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-md-6">
                            <p class="text-thin">
                                Manual de registro académico</b>
                            </p>
                            <a href="/res/manuales/mv2_sistema_informacion_docente.pdf" target="_blank"
                               class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                <i class="fa fa-download"></i>&nbsp;&nbsp;Descargar manual</a>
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