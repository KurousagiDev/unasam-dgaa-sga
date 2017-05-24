@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-4">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Departamento Académico</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="departamento" class="control-label">Departamento</label>
                                <select v-select="departamento" class="form-control" id="departamento"
                                        name="departamento"
                                        v-model="departamento" style="font-size: 12px">
                                    <option value="0">Por favor seleccione el departamento...</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pull-right">
                                    <button class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                            id="btn_seleccionar"
                                            v-on:click="fetchDocentes()" data-target="#panel_docentes, #panel_general"
                                            data-toggle="panel-overlay">Seleccionar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="panel panel-bordered-primary" id="panel_general">
                    <div class="panel-heading">
                        <h3 class="panel-title">Acciones</h3>
                    </div>
                    <div class="panel-body">

                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes con carga</h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="docentes.length > 0">
                        <div class="col-md-12 table-responsive">

                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar un departamento académico y hacer click en
                                <strong>Seleccionar.</strong>
                            </div>
                        </div>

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
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                docentes: [],
                departamento: 0,
                semestre: '2017-1'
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
                fetchDocentes: function () {
                    $('#btn_seleccionar').niftyOverlay('show');

                    this.$http.get('/api/carga', {
                        departamento: this.departamento,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes = response.data;
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                    }).catch(function (response) {
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            },
            computed: {
                docentes_nombrados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '01';
                    }).true;
                },
                docentes_contratados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '02';
                    }).true;
                }
            }
        });
    </script>
@endsection
