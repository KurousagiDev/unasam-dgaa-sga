@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Fotos de los alumnos</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Fotos de los Alumnos</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Fotos de los Alumnos
                    </h3>
                    <input type="hidden" value="{{$escuelas}}" id="escuelas">
                    <input type="hidden" value="{{$semestres}}" id="semestres">
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="semestre" class="control-label">Semestre</label>
                            <select class="form-control" id="semestre" v-model="semestre">
                                <option :value="semestre" v-for="semestre in semestres">@{{ semestre }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="ancho" class="control-label">Ancho: </label>
                                <input type="number" class="form-control" id="ancho" v-model="foto_width"
                                       placeholder="Ancho">
                            </div>
                        </div>
                        <div class="col-md-4">

                            <div class="form-group">
                                <label for="alto" class="control-label">Alto: </label>
                                <input type="text" class="form-control" id="alto" v-model="foto_height"
                                       placeholder="Alto">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <h3>@{{ escuela.nombre }}</h3>

                        <div class="row">
                            <table class="table table-bordered table-condensed" id="alumnos">
                                <thead>
                                <tr>
                                    <th width="10%">Código</th>
                                    <th width="20%" style="vertical-align: middle">Alumno</th>
                                    <th width="20%">Foto</th>
                                    <th width="30%">Control</th>
                                    <th width="20%">Estado</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="alumno in alumnos">
                                    <td style="vertical-align: middle">@{{ alumno.alumno }}</td>
                                    <td style="vertical-align: middle">@{{ alumno.NombreCompleto }}</td>
                                    <td class="text-center">
                                        <a href="#">
                                            <img :src="'/res/fotos/'+ alumno.alumno +'.jpg'"
                                                 :width="foto_width + 'px'"
                                                 :height="foto_height + 'px'" v-on:click="viewFoto(alumno, $index)">
                                        </a>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <label for="mensaje" class="control-label">Notificación: </label>
                                            <textarea v-model="alumno.mensaje" id="mensaje" cols="30" rows="5"
                                                      class="form-control"></textarea>
                                            <label class="form-checkbox form-icon"
                                                   :class="{'active' : checkIfMessage(alumno)}">
                                                <input type="checkbox" v-model="alumno.notificar"
                                                       :checked="checkIfMessage(alumno)">
                                                Enviar notificación
                                            </label>
                                        </div>
                                        <br>
                                        <hr>
                                        <button type="button" class="btn btn-danger btn-labeled fa fa-minus"
                                                data-dismiss="modal">
                                            Incorrecto
                                        </button>
                                        <button type="button" class="btn btn-info btn-labeled fa fa-check"
                                                data-dismiss="modal">
                                            Aprobar
                                        </button>
                                    </td>
                                    <td style="vertical-align: middle">
                                        <div v-for="foto in alumno.fotos">
                                            <div class="alert"
                                                 :class="{'alert-danger' : !foto.revisado, 'alert-mint' : foto.revisado}">
                                                <strong>@{{ foto.revisado?'Revisado':'No revisado' }}</strong>
                                            </div>
                                            <div class="alert"
                                                 :class="{'alert-danger' : !foto.correcto, 'alert-mint' : foto.correcto}">
                                                <strong>@{{ foto.correcto?'Foto aprobada':'Foto no aprobada' }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <button type="button" id="btn_modal" class="btn btn-primary btn-xs"
                            data-toggle="modal"
                            data-target="#myModal">

                    </button>
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button"
                                            class="btn btn-default btn-hover-danger btn-icon fa fa-close pull-right"
                                            data-dismiss="modal">
                                    </button>
                                    <h4 class="modal-title" id="myModalLabel">@{{ alumno.NombreCompleto }}</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <img :src="'/res/fotos/'+ alumno.alumno +'.jpg'"
                                                 style="max-width: 600px; max-height: 600px">
                                            <br>
                                            <hr>
                                            <br>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12 col-md-8">
                                            <div class="form-group">
                                                <label>Notificar al estudiante:</label>
                                                <label class="form-checkbox form-icon"
                                                       :class="{'active' : checkIfMessage(alumno)}">
                                                    <input type="checkbox" v-model="alumno.notificar"
                                                           :checked="checkIfMessage(alumno)">Enviar notificación
                                                </label>

                                               <textarea v-model="alumno.mensaje" cols="30" rows="5"
                                                         class="form-control"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-md-2">
                                            <label>&nbsp;</label><br>
                                            <button type="button" class="btn btn-danger btn-labeled fa fa-minus"
                                                    v-on:click="aprobarFoto(alumno, false)">
                                                Incorrecto
                                            </button>
                                        </div>
                                        <div class="col-xs-6 col-md-2">
                                            <label>&nbsp;</label><br>
                                            <button type="button" class="btn btn-info btn-labeled fa fa-check"
                                                    v-on:click="aprobarFoto(alumno, true)">

                                                Aprobar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <div class="col-xs-4">
                                        <button class="btn btn-icon btn-primary fa fa-arrow-left pull-left"
                                                v-on:click=previousImage()></button>
                                    </div>

                                    <div class="col-xs-4 col-xs-offset-4">
                                        <button class="btn btn-icon btn-primary fa fa-arrow-right pull-right"
                                                v-on:click=nextImage()></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$escuelas->count()}}</span>Escuelas
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        <a href="#" v-for="escuela in escuelas | orderBy 'nombre'" class="list-group-item"
           v-on:click="selectEscuela(escuela)">
            <div class="media-left pos-rel">
                <img class="img-circle img-xs" src="{{asset('images/square.png')}}"
                     :alt="escuela.nombre">
            </div>
            <div class="media-body">
                <p class="mar-no">@{{escuela.nombre}}</p>
                <small class="text-muted">@{{escuela.facultad.nombre}}</small>
            </div>
        </a>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
@endsection
@section('js')
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>

    <script>
        $(document).ready(function () {
            $.niftyNav('collapse');

        });
    </script>
    <script>
        new Vue({
            el: 'body',
            data: {
                escuelas: [],
                semestres: [],
                escuela: {},
                semestre: '',
                alumnos: [],
                alumno_index: 0,
                alumno: {},
                foto_width: 140,
                foto_height: 168

            },
            created: function () {
                this.escuelas = JSON.parse($('#escuelas').val());
                this.semestres = JSON.parse($('#semestres').val());
                this.semestre = this.semestres[0];
                $('#escuelas').remove();
                $('#semestres').remove();
            },
            ready: function () {
            },
            methods: {
                selectEscuela: function (escuela) {
                    $('#alumnos').DataTable().destroy();
                    this.escuela = escuela;
                    this.getAlumnos();
                },
                getAlumnos: function () {
                    this.$http.get('/fotos', {
                        escuela: this.escuela.id
                    }).then(function (response) {
                        this.alumnos = response.data.alumnos;
                        Vue.nextTick(function () {
                            $('#alumnos').DataTable();
                        });
                    });
                },
                viewFoto: function (alumno, index) {
                    this.alumno = alumno;
                    this.alumno_index = index;
                    $('#btn_modal').click();
                },
                previousImage: function () {
                    var size = this.alumnos.length;
                    var index = this.alumno_index - 1;
                    if (index < 0) {
                        index = size - 1;
                    }
                    this.alumno_index = index;
                    this.alumno = this.alumnos[index];
                },
                nextImage: function () {
                    var size = this.alumnos.length;
                    var index = this.alumno_index + 1;

                    if (index > size - 1) {
                        index = 0;
                    }
                    this.alumno_index = index;
                    this.alumno = this.alumnos[index];
                },
                checkIfMessage: function (alumno) {
                    if (alumno.mensaje) {
                        return alumno.mensaje.length > 0;
                    }
                    return false;
                },
                aprobarFoto: function (alumno, estado) {

                }
            }
        });
    </script>
@endsection

