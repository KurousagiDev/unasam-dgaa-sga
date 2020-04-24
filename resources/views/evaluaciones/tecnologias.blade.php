@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h2 class="page-header text-overflow">Encuesta</h2>
    <p class="text-light">FICHA SOCIOECONÓMICA</p>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app2">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Por favor complete la siguiente encuesta</h3>
                </div>
                <form action="{{route('evaluaciones.tecnologias.store')}}" method="POST">
                    {{csrf_field()}}
                    <div class="panel-body">
                        <p class="text-thin text-lg">
                            FICHA SOCIOECONÓMICA
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="clasificacion_socioeconomica">CLASIFICACIÓN SOCIOECONÓMICA SEGÚN EL SISFHO</label>
                                    <select name="clasificacion_socioeconomica" id="clasificacion_socioeconomica" required
                                            class="form-control">
                                        <option value="no_probre" {{$tecnologia->clasificacion_socioeconomica === 'no_probre'?'selected':''}}>NO POBRE</option>
                                        <option value="pobre" {{$tecnologia->clasificacion_socioeconomica === 'no_probre'?'selected':''}}>POBRE</option>
                                        <option value="pobreza_extrema" {{$tecnologia->clasificacion_socioeconomica === 'pobreza_extrema'?'selected':''}}>POBREZA EXTREMA</option>
                                        <option value="no_cuenta_con_clasificacion" {{$tecnologia->clasificacion_socioeconomica === 'no_cuenta_con_clasificacion'?'selected':''}}>NO CUENTO CON CLASIFICACIÓN</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sis">CUENTA CON SIS</label>
                                    <select name="sis" id="sis" required
                                            class="form-control">
                                        <option value="no" {{$tecnologia->sis === 'no'?'selected':''}}>NO</option>
                                        <option value="si_gratuito" {{$tecnologia->sis === 'si_gratuito'?'selected':''}}>SÍ, GRATUITO</option>
                                        <option value="si_subsidiado" {{$tecnologia->sis === 'si_subsidiado'?'selected':''}}>SÍ, SUBSIDIADO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="departamento" class="control-label">Departamento: </label>
                                    <input type="text" value="{{$tecnologia->departamento}}" class="form-control" id="departamento" name="departamento" required v-model="departamento">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="provincia" class="control-label">Provincia: </label>
                                    <input type="text" value="{{$tecnologia->provincia}}" class="form-control" id="provincia" name="provincia" required v-model="provincia">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="distrito" class="control-label">Distrito: </label>
                                    <input type="text" value="{{$tecnologia->distrito}}" class="form-control" id="distrito" name="distrito" required v-model="distrito">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="caserio" class="control-label">Caserio: </label>
                                    <input type="text" value="{{$tecnologia->caserio}}" class="form-control" id="caserio" name="caserio" v-model="caserio">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ocupacion_padres" class="control-label">OCUPACIÓN DE LOS PADRES</label>
                                    <select type="text" class="form-control" id="ocupacion_padres" name="ocupacion_padres"  required>
                                        <option value="servidor_publico" {{$tecnologia->ocupacion_padres === 'servidor_publico'?'selected':''}}>SERVIDOR PÚBLICO</option>
                                        <option value="trabajador_independiente" {{$tecnologia->ocupacion_padres === 'trabajador_independiente'?'selected':''}}>TRABAJADOR INDEPENDIENTE</option>
                                        <option value="agricultor" {{$tecnologia->ocupacion_padres === 'agricultor'?'selected':''}}>AGRICULTOR</option>
                                        <option value="se_autosostiene" {{$tecnologia->ocupacion_padres === 'se_autosostiene'?'selected':''}}>SE AUTOSOSTIENE</option>
                                        <option value="otro" {{$tecnologia->ocupacion_padres === 'otro'?'selected':''}}>OTRO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="familiares" class="control-label">NÚMERO DE FAMILIARES: </label>
                                    <input type="number" required class="form-control" id="familiares" name="familiares" v-model="familiares" value="{{$tecnologia->familiares}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="promedio_ingresos_familiares" class="control-label">PROMEDIO INGRESOS FAMILIARES MENSUALES (SOLES) </label>
                                    <select type="text" class="form-control" id="promedio_ingresos_familiares" name="promedio_ingresos_familiares"  required>
                                        <option value="menos_de_500" {{$tecnologia->promedio_ingresos_familiares === 'menos_de_500'?'selected':''}}>MENOS DE 500</option>
                                        <option value="de_500_a_930" {{$tecnologia->promedio_ingresos_familiares === 'de_500_a_930'?'selected':''}}>DE 500 A 930</option>
                                        <option value="de_930_a_2000" {{$tecnologia->promedio_ingresos_familiares === 'de_930_a_2000'?'selected':''}}>DE 930 A 2000</option>
                                        <option value="mas_de_2000" {{$tecnologia->promedio_ingresos_familiares === 'mas_de_2000'?'selected':''}}>MAS DE 2000</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <p class="text-thin text-lg">
                            1. Marque las opciones con las que cuenta en casa
                        </p>
                        <div class="row">
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="pc" name="pc"
                                       data-labelauty="Computadora de escritorio"
                                       v-model="pc" value="1" {{$tecnologia->pc?'checked':''}}>

                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="laptop" name="laptop"
                                       data-labelauty="Laptop"
                                       value="1" {{$tecnologia->laptop?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="smartphone" name="smartphone"
                                       data-labelauty="Smartphone"
                                       value="1" {{$tecnologia->smartphone?'checked':''}}>
                            </div>
                            <div class="text-center col-md-3 col-xs-6">
                                <input type="checkbox" class="form-control labelauty" id="internet" name="internet"
                                       data-labelauty="Internet"
                                       value="1" {{$tecnologia->internet?'checked':''}}>
                            </div>
                        </div>
                        <hr>
                        <p class="text-thin text-lg">
                            2. ¿Cúal considera usted que es su dominio del uso de tecnologías de información?
                        </p>
                        <div class="row">
                            <div class="col-md-4">
                                <select name="nivel" id="nivel" class="form-control">
                                    <option value="5" {{$tecnologia->nivel === 5?'selected':''}}>Muy alto</option>
                                    <option value="4" {{$tecnologia->nivel === 4?'selected':''}}>Alto</option>
                                    <option value="3" {{$tecnologia->nivel === 3?'selected':''}}>Regular</option>
                                    <option value="2" {{$tecnologia->nivel === 2?'selected':''}}>Malo</option>
                                    <option value="1" {{$tecnologia->nivel === 1?'selected':''}}>Muy malo</option>
                                </select>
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
            el: "#app",
            data: {
                ocupacion: 'otro'
            }
        });
    </script>
@endsection
