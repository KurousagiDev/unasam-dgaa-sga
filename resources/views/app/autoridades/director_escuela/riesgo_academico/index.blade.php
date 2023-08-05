@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app" xmlns:v-on="http://www.w3.org/1999/xhtml">
        <div class="col-md-3">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Alumnos en riesgo académico</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="semestre" class="control-badge">Semestre: </label>
                                    <select v-select="semestre" class="form-control" id="semestre"
                                            name="semestre"
                                            v-model="semestre" style="font-size: 12px">
                                        <option value="0">Por favor seleccione el semestre...</option>
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vez" class="control-badge">Veces: </label>
                                    <select v-selectmultiple="veces" class="form-control" id="vez"
                                            name="vez" multiple
                                            v-model="veces" style="font-size: 12px">
                                        @foreach($veces as $vez)
                                            <option value="{{$vez}}">{{$vez}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="escuela" class="control-badge">Escuelas: </label>
                                <select v-selectmultiple="escuelas" class="form-control" id="escuela"
                                        name="escuela" multiple
                                        v-model="escuelas">
                                    <option value="all">Todas las escuelas</option>
                                    <optgroup label="Escuelas">
                                        @foreach($escuelas as $escuela)
                                            <option value="{{$escuela->escuela_id}}">{{$escuela->nombre}}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="tipo" class="control-badge">Tipo: </label>
                                <select v-select="tipo" class="form-control" id="tipo"
                                        name="tipo"
                                        v-model="tipo">
                                    <option value="A">Veces desaprobadas</option>
                                    <!--option value="B">Veces matriculadas</!--option>
                                    <option-- value="C">Veces desaprobadas con matricula en el semestre</option-->
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pull-right">
                                    <button class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                            id="btn_seleccionar"
                                            v-on:click="fetchAlumnos()" data-target="#panel_alumnos, #panel_general"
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
                        <h3 class="panel-title">Resumen</h3>
                    </div>
                    <div class="panel-body" id="table_buttons_container">
                        <div class="row" v-if="alumnos.length > 0">
                            <div class="col-md-12">
                                <p><b>Total de matriculas por riesgo academico: </b> @{{ alumnos.length }}</p>
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    Debe seleccionar una escuela y hacer click en
                                    <strong>Seleccionar.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-bordered-primary" id="panel_alumnos">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de alumnos</h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="alumnos.length > 0">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-condensed table-hover" id="tabla_alumnos" style="font-size: 11px">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th>Nombres y Apellidos</th>
                                    <th>Curso</th>
                                    <th>Sección</th>
                                    <th>Docente</th>
                                    <th>Escuela</th>
                                    <th>Veces</th>
                                    <th>Promedio</th>
                                    <th>Email</th>
                                    <th>Direccion</th>
                                    <th>Celular</th>
                                    <th>Telefono</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, alumno) in alumnos">
                                    <td>@{{ index + 1  }}</td>
                                    <td>@{{ alumno.alumno_id }}</td>
                                    <td>@{{ alumno.alumno }}</td>
                                    <td>@{{ alumno.curso }}</td>
                                    <td>@{{ alumno.seccion }}-@{{ alumno.grupo }}</td>
                                    <td>@{{ alumno.docente }}</td>
                                    <td>@{{ alumno.escuela }}</td>
                                    <td>@{{ alumno.veces }}</td>
                                    <td>@{{ alumno.promedio }}</td>
                                    <td>@{{ alumno.email }}</td>
                                    <td>@{{ alumno.direccion }}</td>
                                    <td>@{{ alumno.celular }}</td>
                                    <td>@{{ alumno.telefono }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                Debe seleccionar una escuela y hacer click en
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
                alumnos: [],
                escuelas: ['all'],
                veces: [3],
                tipo: 'A',
                semestre: "{{config('settings.semestre')}}"
            },
            ready: function () {
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.ocultarPanelesCarga();
            },
            methods: {
                fetchAlumnos: function () {
                    $('#btn_seleccionar').niftyOverlay('show');

                    this.$http.get('/api/riesgo_academico', {
                        escuelas: this.escuelas,
                        semestre: this.semestre,
                        tipo: this.tipo ,
                        veces: this.veces
                    }).then(function (response) {
                        this.alumnos = response.data;
                        this.ocultarPanelesCarga();
                        /**
                         * Reinicializar los tooltips
                         */
                        $("#tabla_alumnos").DataTable().destroy();

                        this.$nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip();
                            var dtHandle = $("#tabla_alumnos").DataTable({
                                select: {
                                    style:    'os',
                                    selector: 'td:first-child'
                                },
                                //  rowId: this.primary_key,
                                //  columns: this.headers,
                                //   data: this.rows,
                                pageLength: 15,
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
                            //this.$dispatch('table', this.dtHandle);
                        });
                    }).catch(function (response) {
                        this.ocultarPanelesCarga();
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                esNombrado: function (docente) {
                    return docente.condicion == 'NOMBRADO';
                },
                esContratado: function (docente) {
                    return docente.condicion == 'CONTRATADO';
                },
                ocultarPanelesCarga: function () {
                    $('#btn_seleccionar').niftyOverlay('hide');
                    $('#btn_seleccionar').niftyOverlay('hide');
                }
            },
            computed: {
                docentes_nombrados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == 'NOMBRADO';
                    }).true;
                },
                docentes_contratados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == 'CONTRATADO';
                    }).true;
                }
            }
        });
    </script>
@endsection
