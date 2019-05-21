@extends('layout.clean')
@section('form')
    <div class="cls-content" id="app">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel">
                <div class="panel-body">
                    <h3 class="pad-btm">Listado de miembros de mesa</h3>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">Miembros de mesa - DOCENTES</h4>
                            <div class="btn-group dropdown">
                                <a href="/res/miembros_de_mesa/21. Miembros de MESA - DOCENTES.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR LISTA</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="text-thin">Miembros de mesa - ESTUDIANTES PREGRADO</h4>
                            <div class="btn-group dropdown">
                                <a href="/res/miembros_de_mesa/22. Miembros de MESA - ESTUDIANTES PREGRADO.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR LISTA</a>
                            </div>
                        </div>
                    </div>
                    <div class="row mar-top pad-top">
                        <div class="col-md-6">
                            <h4 class="text-thin">Miembros de mesa - ESTUDIANTES POSTGRADO</h4>
                            <div class="btn-group dropdown">
                                <a href="/res/miembros_de_mesa/23. Miembros de MESA - ESTUDIANTES POSTGRADO.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR LISTA</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 class="text-thin">Miembros de mesa - ADMINISTRATIVOS</h4>
                            <div class="btn-group dropdown">
                                <a href="/res/miembros_de_mesa/24. Miembros de MESA - ADMINISTRATIVOS.pdf" target="_blank"
                                   class="btn btn-bordered-primary btn-hover-primary bord-no btn-labeled">
                                    DESCARGAR LISTA</a>
                            </div>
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