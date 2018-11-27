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
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="departamento" class="control-badge">Departamento</label>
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
                        <h3 class="panel-title">Resumen</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row" v-if="docentes.length > 0">
                            <div class="col-md-12">
                                <p><b>Total de docentes: </b> @{{ docentes.length }}</p>

                                <p><b>Docentes nombrados: </b> @{{ docentes_nombrados }}</p>

                                <p><b>Docentes contratados: </b> @{{ docentes_contratados }}</p>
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
                    <div class="panel-heading">
                        <h3 class="panel-title">Reportes Generales</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="filtro" class="control-label text-bold">
                                        Filtro
                                    </label>
                                    <select v-model="filtro" id="filtro" class="form-control">
                                        <option value="1">Sólo Nombrados</option>
                                        <option value="2">Sólo Contratados</option>
                                        <!--option value="3">Sólo Jefes de práctica</option-->
                                        <!--option value="4">Todos</option-->
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-30">
                            <div class="col-md-4">
                                <a target="_blank"
                                   :href="'/carga/'+departamento+'?semestre='+semestre+'&filtro='+filtro"
                                   class="btn btn-mint btn-labeled fa fa-folder-open-o">
                                    Cargas
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a target="_blank"
                                   :href="'/departamento/'+departamento+'/horario/'+semestre+'?filtro='+filtro"
                                   class="btn btn-danger btn-labeled fa fa-calendar">
                                    Horarios
                                </a>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <a target="_blank"
                                   :href="'/departamento/'+departamento+'/horario/'+semestre+'?con_carga=1&pdf=1&filtro='+filtro"
                                   class="btn btn-primary btn-labeled fa fa-calendar">
                                    Carga y horarios
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <h3 class="panel-title">Docentes con carga</h3>
                </div>
                <div class="panel-body">
                    <div class="row" v-if="docentes.length > 0">
                        <div class="col-md-12">
                            <table class="table table-condensed table-hover">
                                <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código</th>
                                    <th width="5%">Cond.</th>
                                    <th>Nombres y Apellidos</th>
                                    <th width="5%"></th>
                                    <th width="5%"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(index, docente) in docentes">
                                    <td>@{{index+1}}</td>
                                    <td>@{{ docente.codigo }}</td>
                                    <td>
                                        <div class="badge add-tooltip" data-toggle="tooltip" data-placement="right"
                                             :data-original-title="'Categoria: ' + docente.categoria + ', Dedicación: ' + docente.dedicacion"
                                             :style="'font-size: 9px; background-color: ' + docente.color_condicion ">
                                            @{{ docente.condicion.substr(0,1) }}</div>
                                    </td>
                                    <td>@{{ docente.nombre }}</td>
                                    <td>
                                        <a :href="'/trabajador/' + docente.codigo + '/carga/'+ semestre" target="_blank"
                                           title="Carga" data-toggle="tooltip" data-placement="top"
                                           data-original-title="Ver carga"
                                           class="btn btn-xs btn-icon btn-mint fa fa-folder-open-o"></a>
                                    </td>
                                    <td>
                                        <a :href="'/trabajador/' + docente.codigo + '/horario/'+ semestre"
                                           target="_blank"
                                           title="Horario" data-toggle="tooltip" data-placement="top"
                                           data-original-title="Ver horario"
                                           class="btn btn-xs btn-icon btn-danger fa fa-calendar"></a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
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
                semestre: '{{config('settings.semestre')}}',
                filtro: 1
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

                    this.$http.get('/api/departamento/' + this.departamento + '/carga', {
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes = response.data;
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                        this.$nextTick(function () {
                            $('[data-toggle="tooltip"]').tooltip()
                        });
                    }).catch(function (response) {
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                },
                esNombrado: function (docente) {
                    return docente.condicion == 'NOMBRADO';
                },
                esContratado: function (docente) {
                    return docente.condicion == 'CONTRATADO';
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
