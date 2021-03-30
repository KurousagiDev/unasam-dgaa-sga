@extends('layout.principal')
@section('pagetitle', 'Subir voucher de matrícula')

@section('title')
    <h1 class="page-header text-overflow">Voucher de matrícula</h1>
@endsection
@section('breadcrumb')
    <li>{{$alumno->NombreCompleto}}</li>
    <li class="active">{{$semestre->Semestre}}</li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Subir voucher de matrícula</h3>
                </div>
                <div class="panel-body">
                    <form action="/alumno/{{$alumno->alumno}}/voucher/{{$semestre->Semestre}}" method="POST"
                          enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="numero" class="control-label">Número: <span
                                                class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="numero" name="numero" v-model="numero"
                                           required>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="fecha" class="control-label">Fecha: <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" v-model="fecha"
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="operacion" class="control-label">Código de operacion: </label>
                                    <input type="text" class="form-control" id="operacion" name="operacion"
                                           v-model="operacion">
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="tipo" class="control-label">Tipo: <span
                                                class="text-danger">*</span></label>
                                    <select class="form-control" id="tipo" name="tipo" v-model="tipo" required>
                                        <option value="matricula">Matrícula</option>
                                        <option value="creditos">Créditos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="monto" class="control-label">Monto: (S/.)<span
                                                class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="monto" name="monto" v-model="monto"
                                           required>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label for="archivo" class="control-label">Archivo: <span
                                                class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="archivo" name="archivo"
                                           v-model="archivo"
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-md-4 col-md-offset-4 text-center">
                                <button class="btn btn-primary btn-block">Subir voucher</button>
                            </div>
                        </div>
                    </form>
                    @if($vouchers->count() > 0)
                    <hr>
                        <div class="row">
                            <div class="col-xs-12">
                                <h4>Vouchers subidos</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Número</th>
                                        <th>Fecha</th>
                                        <th>Cod. Op.</th>
                                        <th>Monto</th>
                                        <th>Voucher</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($vouchers as $voucher)
                                    <tr>
                                        <td class="text-center">{{$voucher->numero}}</td>
                                        <td class="text-center">{{$voucher->fecha}}</td>
                                        <td class="text-center">{{$voucher->operacion}}</td>
                                        <td class="text-center">S/ {{$voucher->monto}}</td>
                                        <td class="text-center">
                                            <a href="/res/vouchers/{{$voucher->archivo}}"
                                               data-fancybox="Voucher"
                                               data-caption="Imágenes">
                                                @if(substr($voucher->archivo, -3) =='pdf')
                                                    <div>
                                                        <iframe src="/res/vouchers/{{$voucher->archivo}}"
                                                                data-fancybox="Voucher/{{$voucher->archivo}}"
                                                                width="300" height="300"></iframe>
                                                        Ampliar
                                                    </div>
                                                @else
                                                    <img src="/res/vouchers/{{$voucher->archivo}}"
                                                         width="150" height="150">
                                                @endif
                                            </a>

                                        </td>
                                        <td class="text-center">
                                            <form action="/vouchers/{{$voucher->id}}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}" method="POST">
                                                {{csrf_field()}}
                                                {{method_field('DELETE')}}
                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                    <tfooter>
                                        <tr>
                                            <th colspan="3" class="text-right">Total</th>
                                            <th class="text-center">S/. {{$vouchers->sum('monto')}}</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfooter>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')

    <link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
    <link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">
    <style>
        td, th { vertical-align:  middle !important;}
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/dropzone.js')}}"></script>
    <script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                filtro: '',
                alumno: '',
                semestres: [],
                matricula: {
                    cursos: [],
                    estado: {},
                    semestre: '',
                    escuela: ''
                },
            },
            created: function () {
                this.alumno = $("#alumno").val();
            },
            ready: function () {
                $("#list_matriculas").niftyOverlay();

                $("#list_matriculas").niftyOverlay('show');
                this.$http.get('/api/alumno/' + this.alumno + '/verificacion').then(function (response) {
                    this.semestres = response.data.semestres;
                    Vue.nextTick(function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    $("#list_matriculas").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#list_matriculas").niftyOverlay('hide');
                });
            },
            methods: {
                seleccionarSemestre: function (semestre) {

                    _.forEach(this.semestres, function (escuela) {
                        _.forEach(escuela, function (semestre) {
                            semestre.seleccionado = false;
                        });
                    });

                    $("#list_matriculas").niftyOverlay('show');
                    this.$http.get('/api/alumno/' + this.alumno + '/verificacion/' + semestre.semestre).then(function (response) {
                        console.log(semestre);
                        $("#list_matriculas").niftyOverlay('hide');
                        this.matricula.estado = semestre.estado;
                        this.matricula.semestre = semestre.semestre;
                        this.matricula.escuela = semestre.escuela;
                        this.matricula.cursos = response.data.cursos;
                        semestre.seleccionado = true;
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#list_matriculas").niftyOverlay('hide');
                    });
                }
            }
        });
    </script>
@endsection
