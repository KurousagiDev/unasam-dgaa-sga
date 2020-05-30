@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ACTUALIZACIÓN DE DATOS</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">ACTUALIZACIÓN DE DATOS</h3>
                </div>
                <form action="{{route('evaluaciones.actualizacion_datos.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <input type="hidden" id="departamentos" value="{{$departamentos}}">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Ingrese en los siguientes campos la ubicación en la que se encuentra ACTUALMENTE, use datos precisos y reales. Gracias.
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Datos de ubigeo</h5>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="departamento_id" class="control-label">Departamento: </label>
                                    <select class="form-control" id="departamento_id" v-model="departamento">
                                        <option :value="departamento" v-for="departamento in departamentos">
                                            @{{ departamento.nombre }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="provincia" class="control-label">Provincia: </label>
                                    <select class="form-control" id="provincia_id" v-model="provincia">
                                        <option :value="provincia" v-for="provincia in departamento.provincias">
                                            @{{ provincia.nombre }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="distrito_id" class="control-label">Distrito: <span
                                                class="text-danger">*</span></label>
                                    <select class="form-control" id="distrito_id" name="distrito_id"
                                            v-model="form.distrito_id" required>
                                        <option :value="distrito.id" v-for="distrito in provincia.distritos">
                                            @{{ distrito.nombre }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cacerio" class="control-label">Cacerío: </label>
                                    <input type="text" class="form-control" id="cacerio" name="cacerio"
                                           v-model="form.cacerio">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="direccion" class="control-label">Direccion: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="direccion" name="direccion"
                                           v-model="direccion" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dni" class="control-label">Dni: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="dni" name="Dni" v-model="dni" required
                                           maxlength="8" pattern=".{8,}" title="Debe tener 8 caracteres">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email" class="control-label">Correo personal: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="email" name="Email" v-model="email" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="correo_institucional" class="control-label">Correo institucional: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="correo_institucional" name="correo_institucional" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="celular" class="control-label">Celular: </label>
                                    <input type="text" class="form-control" id="celular" name="Celular" v-model="celular">
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit"
                                    class="btn btn-bordered-primary btn-hover-primary pull-right">
                                <i class="ti-save"></i> Guardar mi respuesta
                            </button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>

    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td, th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty + label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            ready: function () {
                this.departamentos = JSON.parse($("#departamentos").val());
                $("#panel").niftyOverlay();
            },
            data: {
                departamentos: [],
                departamento: {
                    provincias: []
                },
                provincia: {
                    distritos: []
                },
                form: {
                    distrito_id: ''
                }
            },
            methods: {}
        });
    </script>
@endsection
