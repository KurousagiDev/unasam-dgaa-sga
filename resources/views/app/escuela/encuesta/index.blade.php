@extends('layout.principal')
{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Reporte de encuestas por alumno
    </h1>
@endsection
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-3 col-xs-12">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Filtros</h3>
                </div>
                <div class="panel-body" id="panel_filtros" data-target="#panel_filtros">
                    <div class="row">


                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="semestre" class="control-label">Semestre</label>
                                <select class="form-control" id="semestre" name="semestre" v-model="semestre">
                                    <option :value="semestre.Semestre"
                                            v-for="semestre in semestres">@{{semestre.Semestre}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="escuela" class="control-label">Escuela</label>
                                <select class="form-control" id="escuela" name="escuela" v-model="escuela">
                                    <option :value="escuela.id"
                                            v-for="escuela in escuelas">@{{escuela.nombre}}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-12">
                            <button type="submit" @click="buscarCursos()" class="
                        btn btn-primary pull-right btn-labeled fa fa-send">
                            Seleccionar
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12" id="table_buttons_container">

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-9 col-xs-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-body" id="panel_cursos" data-target="#panel_cursos">
                    <table v-if="cursos.length > 0" class="table" id="tabla_cursos">
                        <thead>
                        <tr>
                            <th width="3%">N°</th>
                            <th>Cur.</th>
                            <th width="3%">Ci.</th>
                            <th>Curso</th>
                            <th>Nombre</th>
                            <th width="3%">Sec.</th>
                            <th>Docente</th>
                            <th width="3%">Mat.</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(index, curso) in cursos">
                            <td>@{{ index + 1 }}</td>
                            <td>@{{ curso.curricula }}</td>
                            <td>@{{ curso.ciclo }}</td>
                            <td>
                                @{{ curso.curso }}
                            </td>
                            <td>
                                <a :href="'/escuela/'+ curso.escuela + '/encuesta/'+ curso.CursoProgramado">
                                    @{{ curso.nombre }}
                                </a>
                            </td>
                            <td>@{{ curso.seccion }}</td>
                            <td>@{{ curso.docente }}</td>
                            <td>@{{ curso.matriculados }}</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar una escuela y un semestre, y hacer click en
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
        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        table {
            font-size: 11px !important;
        }
    </style>
@endsection
@section('js')
    <script src="{{asset('js/plugins/echarts/dist/echarts-all-english-v2.js')}}"></script>
    <script>
        $('#escuela_encuesta_index').attr('class', 'active');

        new Vue({
            el: "#app",
            data: {
                escuelas: [],
                escuela: 0,
                semestres: [],
                semestre: '',
                cursos: []
            },
            ready: function () {
                $("#panel_filtros").niftyOverlay();
                $("#panel_cursos").niftyOverlay();

                $("#panel_filtros").niftyOverlay('show');
                this.$http.get('/api/escuela').then(function (response) {
                    this.escuelas = response.data.escuelas;
                    this.escuela = response.data.escuela;
                    $("#panel_filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#panel_filtros").niftyOverlay('hide');
                });
                this.$http.get('/api/semestres').then(function (response) {
                    this.semestres = response.data.semestres;
                    this.semestre = response.data.semestre_activo;
                    $("#panel_filtros").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#panel_filtros").niftyOverlay('hide');
                });
            },
            methods: {
                buscarCursos: function () {
                    $("#panel_cursos").niftyOverlay('show');
                    $("#tabla_cursos").DataTable().destroy();
                    this.$http.get('/api/escuela/' + this.escuela + '/encuesta', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.cursos = response.data.cursos;
                        this.iniciarDataTable();
                        $("#panel_cursos").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#panel_cursos").niftyOverlay('hide');
                    });
                },
                iniciarDataTable: function () {
                    this.$nextTick(function () {
                        $('[data-toggle="tooltip"]').tooltip();
                        var dtHandle = $("#tabla_cursos").DataTable({
                            select: {
                                style: 'os',
                                selector: 'td:first-child'
                            },
                            //  rowId: this.primary_key,
                            //  columns: this.headers,
                            //   data: this.rows,
                            pageLength: 25,
                            language: {
                                "sProcessing": "Procesando...",
                                "sLengthMenu": "Mostrar _MENU_ registros",
                                "sZeroRecords": "No se encontraron resultados",
                                "sEmptyTable": "Ningún dato disponible en esta tabla",
                                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                                "sInfoPostFix": "",
                                "sSearch": "Buscar:",
                                "sUrl": "",
                                "sInfoThousands": ",",
                                "sLoadingRecords": "Cargando...",
                                "oPaginate": {
                                    "sFirst": "Primero",
                                    "sLast": "Último",
                                    "sNext": "Siguiente",
                                    "sPrevious": "Anterior"
                                },
                                "oAria": {
                                    "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                                }
                            },
                            buttons: [
                                {
                                    extend: 'pdfHtml5',
                                    className: 'btn btn-danger btn-labeled fa fa-file-pdf-o',
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                },
                                {
                                    extend: 'excelHtml5',
                                    text: 'Excel',
                                    className: 'btn btn-success btn-labeled fa fa-file-excel-o'
                                },
                                {
                                    extend: 'print',
                                    text: 'Imprimir',
                                    className: 'btn btn-primary btn-labeled fa fa-print',
                                    customize: function (win) {
                                        $(win.document.body)
                                                .css('font-size', '8pt !important')
                                                .prepend(
                                                        '<img src="/images/logo_fras_lg.png" />'
                                                );

                                        $(win.document.body).find('table')
                                                .addClass('compact')
                                                .addClass('table-condensed')
                                                .css('font-size', '7pt');
                                        $(win.document.body).find('tr')
                                                .addClass('pad-no')
                                    },
                                    exportOptions: {
                                        columns: ':visible',
                                    }
                                },
                                {
                                    extend: 'colvis',
                                    text: 'Ver/Ocultar columnas',
                                    className: 'btn btn-purple btn-labeled fa fa-eye'
                                }
                            ]
                        });
                        dtHandle.buttons()
                                .container()
                                .appendTo('#table_buttons_container');
                    });
                }
            }
        });
    </script>
@endsection
