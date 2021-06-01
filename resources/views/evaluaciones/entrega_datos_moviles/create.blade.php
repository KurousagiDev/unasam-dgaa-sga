@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">ENCUESTA A LOS ESTUDIANTES PARA LA ENTREGA DE DATOS MÓVILES</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">ENCUESTA A LOS ESTUDIANTES PARA LA ENTREGA DE DATOS MÓVILES</h3>
                </div>
                <form action="{{route('evaluaciones.erenovacion_datos_moviles.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <input type="hidden" id="departamentos" value="{{$departamentos}}">
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-thin text-lg">
                                    INSTRUCCIONES
                                </p>
                                <p>
                                    Ingrese en los siguientes campos la ubicación en la que se encuentra ACTUALMENTE
                                    recibiendo sus clases, use datos precisos y reales. Gracias.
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
                                    <input type="hidden" v-model="departamento.id" name="departamento_id">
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
                                    <input type="hidden" v-model="provincia.id" name="provincia_id">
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
                                    <label for="localidad" class="control-label">Localidad: </label>
                                    <input type="text" class="form-control" id="localidad" name="localidad"
                                           value="{{utf8_encode($entrega->localidad)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="direccion" class="control-label">Dirección: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="direccion" name="direccion"
                                           value="{{utf8_encode($entrega->direccion)}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="centro_poblado" class="control-label">Centro poblado: </label>
                                    <input type="text" class="form-control" id="centro_poblado" name="centro_poblado" value="{{utf8_encode($entrega->centro_poblado)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cacerio" class="control-label">Cacerio: </label>
                                    <input type="text" class="form-control" id="cacerio" name="cacerio" value="{{utf8_encode($entrega->cacerio)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="aahh" class="control-label">AA HH: </label>
                                    <input type="text" class="form-control" id="aahh" name="aahh" value="{{utf8_encode($entrega->aahh)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="claro" name="claro"
                                       data-labelauty="Claro" value="1" {{$entrega->claro?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="movistar" name="movistar"
                                       data-labelauty="Movistar" value="1" {{$entrega->movistar?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="bitel" name="bitel"
                                       data-labelauty="Bitel" value="1" {{$entrega->bitel?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="entel" name="entel"
                                       data-labelauty="Entel" value="1" {{$entrega->entel?'checked':''}}>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cobertura">Tipo de cobertura del operador</label>
                                    <select name="cobertura" id="cobertura" required
                                            class="form-control">
                                        <option value="2g" {{$entrega->cobertura === '2g'?'selected':''}}>2G</option>
                                        <option value="3g" {{$entrega->cobertura === '3g'?'selected':''}}>3G</option>
                                        <option value="4g" {{$entrega->cobertura === '4g'?'selected':''}}>4G</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nivel_satisfacion">Nivel de satisfacción del servicio de los Datos Móviles</label>
                                    <select name="nivel_satisfacion" id="nivel_satisfacion" required
                                            class="form-control">
                                        <option value="optimo" {{$entrega->nivel_satisfacion === 'optimo'?'selected':''}}>Óptimo</option>
                                        <option value="regular" {{$entrega->nivel_satisfacion === 'regular'?'selected':''}}>Regular</option>
                                        <option value="deficiente" {{$entrega->nivel_satisfacion === 'deficiente'?'selected':''}}>Deficiente</option>
                                    </select>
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

                for (let i in this.departamentos){
                    let dep = this.departamentos[i];
                    if(dep.id == '{{$entrega->departamento_id}}'){
                        this.departamento = dep;
                    }
                }

                for (let j in this.departamento.provincias){
                    let prov = this.departamento.provincias[j];
                    if(prov.id == '{{$entrega->provincia_id}}'){
                        this.provincia = prov;
                    }
                }

               this.form.distrito_id = '{{$entrega->distrito_id}}';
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
