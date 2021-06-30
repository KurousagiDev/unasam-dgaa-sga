@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">FICHA SOCIOECONÓMICA</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app23">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Por favor complete la siguiente encuesta</h3>
                </div>
                <form action="{{route('evaluaciones.ficha_docente.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <p class="text-thin text-lg">
                            1. DATOS PERSONALES
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dni" class="control-label">Dni: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="dni" name="user[Dni]" v-model="dni" required
                                           maxlength="8" pattern=".{8,}" title="Debe tener 8 caracteres" value="{{user()->Dni}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento: <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="user[FechaNacimiento]"
                                           v-model="FechaNacimiento" value="{{user()->FechaNacimiento}}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sexo" class="control-label">Sexo: <span class="text-danger">*</span></label>
                                    <select required class="form-control" id="sexo" name="user[sexo]" v-model="sexo">
                                        <option value="M" {{user()->sexo === 'M'?'selected':''}}>Masculino</option>
                                        <option value="F" {{user()->sexo === 'F'?'selected':''}}>Femenino</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estado_civil" class="control-label">Estado civil: <span class="text-danger">*</span></label>
                                    <select required class="form-control" id="estado_civil" name="ficha[estado_civil]" v-model="estado_civil">
                                        <option value="Soltero" {{$ficha->estado_civil === 'Soltero'?'selected':''}}>Soltero</option>
                                        <option value="Casado" {{$ficha->estado_civil === 'Casado'?'selected':''}}>Casado</option>
                                        <option value="Divorciado" {{$ficha->estado_civil === 'Divorciado'?'selected':''}}>Divorciado</option>
                                        <option value="Viudo" {{$ficha->estado_civil === 'Viudo'?'selected':''}}>Viudo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nombre_familiar" class="control-label">Nombre de un familiar en caso de emergencia: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre_familiar" name="ficha[nombre_familiar]" v-model="nombre_familiar"
                                    required value="{{utf8_encode($ficha->nombre_familiar)}}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="telefono_familiar" class="control-label">Teléfono de un familiar en caso de emergencia: </label>
                                    <input type="text" class="form-control" id="telefono_familiar" name="ficha[telefono_familiar]" v-model="telefono_familiar"
                                           required value="{{utf8_encode($ficha->telefono_familiar)}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="departamento" class="control-label">Departamento: <span class="text-danger">*</span> </label>
                                    <input type="text" value="{{utf8_encode($ficha->departamento)}}" class="form-control" id="departamento" name="ficha[departamento]" required v-model="departamento">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="provincia" class="control-label">Provincia: <span class="text-danger">*</span> </label>
                                    <input type="text" value="{{utf8_encode($ficha->provincia)}}" class="form-control" id="provincia" name="ficha[provincia]" required v-model="provincia">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="distrito" class="control-label">Distrito: <span class="text-danger">*</span> </label>
                                    <input type="text" value="{{utf8_encode($ficha->distrito)}}" class="form-control" id="distrito" name="ficha[distrito]" required v-model="distrito">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Direccion" class="control-label">Dirección: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Direccion" name="user[Direccion]"
                                           v-model="Direccion" value="{{utf8_encode(user()->Direccion)}}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Celular" class="control-label">Celular: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Celular" name="user[Celular]"
                                           v-model="Celular" value="{{user()->Celular}}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="correo_institucional" class="control-label">Correo institucional:</label>
                                    <input type="text" class="form-control" id="correo_institucional" name="user[correo_institucional]"
                                           v-model="correo_institucional" value="{{user()->correo_institucional}}">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <p class="text-thin text-lg">
                            2. FORMACIÓN ACADÉMICA
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Grado" class="control-label">Grado: <span class="text-danger">*</span></label>
                                    <select required class="form-control" id="Grado" name="user[Grado]" v-model="trabajador.Grado">
                                        <option value="B" {{user()->Grado=='B'?'selected':''}}>Bachiller</option>
                                        <option value="M" {{user()->Grado=='M'?'selected':''}}>Master</option>
                                        <option value="D" {{user()->Grado=='D'?'selected':''}}>Doctorado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                    <div class="form-group">
                                    <label for="titulo" class="control-label">Título: <span class="text-danger">*</span> </label>
                                    <input type="text" value="{{utf8_encode($ficha->titulo)}}" class="form-control"
                                           id="titulo" name="ficha[titulo]" required v-model="titulo">
                                </div>
                            </div>
                        </div>
                        <p class="text-thin text-lg">
                            3. CONDICIÓN LABORAL
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tiempo_servicio" class="control-label">Años de servicio: <span class="text-danger">*</span> </label>
                                    <input type="number" value="{{$ficha->tiempo_servicio}}" class="form-control"
                                           id="tiempo_servicio" name="ficha[tiempo_servicio]" required v-model="tiempo_servicio">
                                </div>
                            </div>
                        </div>
                        <p class="text-thin text-lg">
                            4. SISTEMA PREVISIONAL
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select required class="form-control" id="sistema_previsional" name="ficha[sistema_previsional]">
                                        <option value="AFP" {{$ficha->sistema_previsional=='AFP'?'selected':''}}>AFP</option>
                                        <option value="ONP" {{$ficha->sistema_previsional=='ONP'?'selected':''}}>ONP</option>
                                        <option value="OTRO" {{$ficha->sistema_previsional=='OTRO'?'selected':''}}>OTRO</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <p class="text-thin text-lg">
                            5. ASPECTO SOCIOECONOMICO
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="clasificacion_socioeconomica">CLASIFICACIÓN SOCIOECONÓMICA SEGÚN EL SISFHO <span class="text-danger">*</span> </label>
                                    <select name="ficha[clasificacion_socioeconomica]" id="clasificacion_socioeconomica" required
                                            class="form-control">
                                        <option value="NO POBRE" {{$ficha->clasificacion_socioeconomica === 'NO POBRE'?'selected':''}}>NO POBRE</option>
                                        <option value="POBRE" {{$ficha->clasificacion_socioeconomica === 'POBRE'?'selected':''}}>POBRE</option>
                                        <option value="POBREZA EXTREMA" {{$ficha->clasificacion_socioeconomica === 'POBREZA EXTREMA'?'selected':''}}>POBREZA EXTREMA</option>
                                        <option value="NO CUENTO" {{$ficha->clasificacion_socioeconomica === 'NO CUENTO'?'selected':''}}>NO CUENTO CON CLASIFICACIÓN</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <p class="text-thin text-lg">
                            6. ASPECTO DE SALUD
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="aspecto_salud" class="control-label">Seguro <span class="text-danger">*</span></label>
                                    <select class="form-control" id="aspecto_salud" name="ficha[aspecto_salud]" required>
                                        <option value="ESSALUD" {{$ficha->aspecto_salud === 'ESSALUD'?'selected':''}}>ESSALUD</option>
                                        <option value="SIS" {{$ficha->aspecto_salud === 'SIS'?'selected':''}}>SIS</option>
                                        <option value="OTRO" {{$ficha->aspecto_salud === 'OTRO'?'selected':''}}>OTRO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="discapacidad" class="control-label">&nbsp;</label><br>
                                <input type="checkbox" class="form-control labelauty" id="discapacidad"
                                       name="ficha[discapacidad]" data-labelauty="Presenta discapacidad" v-model="discapacidad" value="1" {{$ficha->discapacidad?'checked':''}}>
                            </div>
                            <div class="col-md-3">
                                <label for="conadis" class="control-label">&nbsp;</label><br>
                                <input type="checkbox" class="form-control labelauty" id="conadis"
                                       name="ficha[conadis]" data-labelauty="Tiene CONADIS" v-model="conadis" value="1" {{$ficha->conadis?'checked':''}}>
                            </div>
                        </div>
                        <p class="text-thin text-lg">
                            7. SERVICIOS INFORMÁTICOS
                        </p>
                        <div class="row">
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="pc" name="ficha[pc]"
                                       data-labelauty="Computadora de escritorio"
                                       v-model="pc" value="1" {{$ficha->pc?'checked':''}}>

                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="laptop" name="ficha[laptop]"
                                       data-labelauty="Laptop"
                                       value="1" {{$ficha->laptop?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="smartphone" name="ficha[smartphone]"
                                       data-labelauty="Smartphone"
                                       value="1" {{$ficha->smartphone?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="internet" name="ficha[internet]"
                                       data-labelauty="Internet"
                                       value="1" {{$ficha->internet?'checked':''}}>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-bordered-primary btn-hover-primary pull-right">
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
            el: "#app2",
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
