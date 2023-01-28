@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ACTUALIZACIÓN DE DATOS</p>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">ACTUALIZACIÓN DE DATOS</h3>
                </div>
                <form action="{{ route('evaluaciones.actualizacion_perfil.store') }}" enctype="multipart/form-data" method="POST">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Por favor ingrese los datos que están consignados en su DNI, tal y como se muestran en su documento. Estos datos son necesarios
                                    para validar su identidad y por requerimiento de la SUNEDU.
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>1. Datos generales</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dni" class="control-label">Número de DNI: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="dni" name="dni"
                                           value="{{utf8_encode($actualizacion->dni)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email" class="control-label">Correo personal: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="email" name="email"
                                           value="{{utf8_encode($actualizacion->email)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email_institucional" class="control-label">Correo institucional: </label>
                                    <input type="text" class="form-control" id="email_institucional" name="email_institucional"
                                           value="{{utf8_encode($actualizacion->email_institucional)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="apellido_paterno" class="control-label">Apellido paterno: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno"
                                           value="{{utf8_encode($actualizacion->apellido_paterno)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="apellido_materno" class="control-label">Apellido materno: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="apellido_materno" name="apellido_materno"
                                           value="{{utf8_encode($actualizacion->apellido_materno)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nombres" class="control-label">Nombres: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombres" name="nombres"
                                           value="{{utf8_encode($actualizacion->nombres)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="direccion" class="control-label">Dirección: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="direccion" name="direccion"
                                           value="{{utf8_encode($actualizacion->direccion)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ubigeo" class="control-label">Ubigeo: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ubigeo" name="ubigeo"
                                           value="{{utf8_encode($actualizacion->ubigeo)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento: <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                           value="{{utf8_encode($actualizacion->fecha_nacimiento)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="imagen_dni" class="control-label">Imagen de su DNI: <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="imagen_dni" name="imagen_dni"
                                           value="{{utf8_encode($actualizacion->imagen_dni)}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit"
                                        class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar mis datos
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty+label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
@endsection
