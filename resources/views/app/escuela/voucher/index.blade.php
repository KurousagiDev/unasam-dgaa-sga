@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Validación de Vouchers - {{$escuela->nombre}}</h3>
                    </div>
                    <div class="panel-body table-responsive">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="text-light text-bold">Escuela</label>
                                <select class="form-control" name="escuela_id" id="escuela_id" v-model="escuela_id">
                                    @foreach($escuelas as $e)
                                        <option value="{{$e->escuela_id}}">{{$e->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Mostrar solo pendientes</label><br>
                                <select class="form-control" name="semestre" id="semestre"
                                        v-model="pendientes">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label><br>
                                <a :href="'/escuela/'+escuela_id+'/voucher?pendientes='+pendientes"
                                   class="btn btn-default">Seleccionar
                                </a>
                            </div>

                        </div>
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Voucher</th>
                                <th>Datos</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($vouchers as $key=>$voucher)
                                <tr>
                                    <td style="vertical-align: middle">
                                        <a href="/alumno/{{$voucher->codigo}}/voucher/{{$voucher->semestre}}" target="_blank">
                                            <h4>{{$voucher->codigo}}</h4>
                                            {{$voucher->nombre_completo}}</a>
                                        @if($voucher->valido)
                                            <div class="label label-success">Válido <i class="fa fa-check"></i>
                                            </div>
                                        @else
                                            <div class="label label-danger">No válido <i class="fa fa-remove"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="/res/vouchers/{{$voucher->archivo}}"
                                           data-fancybox="alumno{{--str_replace('.','-',$voucher->alumno_id)--}}"
                                           data-caption="Imágenes">
                                            @if(substr($voucher->archivo, -3) =='pdf')
                                                <div>
                                                    <iframe src="/res/vouchers/{{$voucher->archivo}}"
                                                            width="300" height="300"></iframe>
                                                    Ampliar
                                                </div>
                                            @else
                                                <img src="/res/vouchers/{{$voucher->archivo}}"
                                                     width="150" height="150">
                                            @endif
                                        </a>
                                    </td>
                                    <td>
                                        <dl>
                                            <dt>Número</dt>
                                            <dd>{{$voucher->numero}}</dd>
                                            <dt>Fecha</dt>
                                            <dd>{{$voucher->fecha}}</dd>
                                            <dt>Código de operación</dt>
                                            <dd>{{$voucher->operacion}}</dd>
                                            <dt>Monto</dt>
                                            <dd>S/. {{$voucher->monto}}</dd>
                                            <dt>Tipo</dt>
                                            <dd>{{$voucher->tipo}}</dd>
                                        </dl>
                                    </td>
                                    <td>
                                        <form action="/vouchers/{{$voucher->id}}"
                                              method="POST">
                                            {{csrf_field()}}
                                            {{method_field('PATCH')}}
                                            <div class="form-group ">
                                                @if($voucher->valido)
                                                    <button type="submit" name="valido" value="0"
                                                            class="btn btn-danger btn-labeled fa fa-remove">Quitar validación
                                                    </button>
                                                @else
                                                    <button type="submit" name="valido" value="1"
                                                            class="btn btn-success btn-labeled fa fa-check">Validar
                                                    </button>
                                                @endif
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
        td, th { vertical-align:  middle !important;}

    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">

@endsection
@section('js')
    <script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
    <script>

        new Vue({
            el: "#app",
            data: {
                docentes: [],
                pendientes: {{$pendientes?1:0}},
                departamento: 0,
                semestre: '{{config('settings.semestre')}}',
                escuela_id: '{{$escuela->id}}'
            },
            ready: function () {
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                $('#btn_seleccionar').niftyOverlay('hide');
                $('#btn_seleccionar').niftyOverlay('hide');

            },
            methods: {
                validarDni: function (id, valido) {
                    this.$http.patch('./dni/' + id, {
                        valido: valido
                    });
                }
            }
        });
    </script>
@endsection
