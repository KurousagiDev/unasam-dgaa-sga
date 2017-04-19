@extends('layout.principal')
@section('pagetitle', 'Ficha socioeconómica')

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Registrar nueva ficha</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="panel panel-bordered-info panel-info" id="ficha">
        <div id="ficha-wizard">
            {{-- Wizard heading --}}
            @include('pages.ficha.wizard_heading')
            <hr>
            {{--Wizard body--}}

            <form id="ficha-wizard-form" v-ajax complete="Ficha guardada!" method="POST"
                  action="{{route('alumno.ficha.store', $alumno)}}" novalidate>
                <div class="panel-body">
                    <div class="tab-content">
                        {{--Datos generales--}}
                        <div id="datos-generales" class="tab-pane active in">
                            <h3>Estudiante</h3>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="apellido_paterno" class="control-label">Apellido paterno</label>
                                    <input type="text" class="form-control" id="apellido_paterno"
                                           value="{{ucfirst($alumno->ApellidoPaterno)}}"
                                           placeholder="Apellido paterno" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="apellido_materno" class="control-label">Apellido materno</label>
                                    <input type="text" class="form-control" id="apellido_materno"
                                           value="{{ucfirst($alumno->ApellidoMaterno)}}"
                                           placeholder="Apellido materno" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nombre" class="control-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre"
                                           placeholder="Nombre" value="{{ucfirst($alumno->Nombre)}}"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facultad" class="control-label">Facultad</label>
                                    <input type="text" class="form-control" id="facultad"
                                           value="{{$alumno->escuelas->facultad->nombre}}"
                                           placeholder="Facultad" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="escuela" class="control-label">Escuela</label>
                                    <input type="text" class="form-control" id="escuela"
                                           placeholder="Escuela" value="{{$alumno->escuelas->nombre}}"
                                           readonly>
                                </div>
                            </div>

                            @include('pages.ficha.datos_generales')
                        </div>

                        {{--Datos de la familia--}}
                        <div id="datos_familia" class="tab-pane fade">
                            @include('pages.ficha.datos_familia')
                        </div>

                        {{--Situacion economica--}}
                        <div id="situacion_economica" class="tab-pane">
                            @include('pages.ficha.situacion_economica')
                        </div>

                        {{--Situacion vivienda--}}

                        <div id="situacion_vivienda" class="tab-pane">
                            @include('pages.ficha.situacion_vivienda')
                        </div>

                        {{--Situacion salud--}}

                        <div id="situacion_salud" class="tab-pane">
                            @include('pages.ficha.situacion_salud')
                        </div>

                        {{--Observaciones--}}

                        <div id="observaciones" class="tab-pane">
                            @include('pages.ficha.observaciones')
                        </div>
                    </div>
                </div>

                <!--Footer button-->
                <div class="panel-footer text-right">
                    <div class="box-inline">
                        <button type="button" class="previous btn btn-purple disabled btn-labeled fa fa-arrow-left">
                            Anterior
                        </button>
                        <button type="button" class="next btn btn-purple btn-labeled fa fa-arrow-right">Siguiente
                        </button>
                        <button type="submit" v-on:click.prevent="submit()" class="finish btn btn-warning btn-labeled fa fa-save" disabled=""
                                style="display: none;">
                            Finalizar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/wizard_components.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/wizard_components.js')}}"></script>
    <script src="https://unpkg.com/vue-validator@3.0.0-alpha.2/dist/vue-validator.min.js"></script>
    <script src="{{elixir('js/ficha.js')}}"></script>
@endsection