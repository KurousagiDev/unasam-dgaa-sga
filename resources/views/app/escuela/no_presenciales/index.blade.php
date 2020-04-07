@extends('layout.principal')
@section('pagetitle', 'Cursos no presenciales - ' . $escuela->nombre . ' - ' . $semestre)
@section('title')
    <h1 class="page-header text-overflow">Cursos no presenciales</h1>
@endsection
@section('breadcrumb')
    <li>{{$escuela->nombre}}</li>
    <li class="active">{{$semestre}}</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Lista de cursos</h3>
            </div>
            <div class="panel-body">
                @include('app.escuela._selector_escuelas', compact('semestres','escuelas') + ['modulo' => 'no_presenciales'])
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="text-thin">Sílabos</h4>
                    </div>
                    <div class="col-md-4 text-right">
                        <button class="btn btn-default" @click="iniciarTabla">Opciones de exportación</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-condensed" id="tabla_silabos" style="font-size: 11px">
                            <thead>
                            <tr>
                                <th>N</th>
                                <th>Código</th>
                                <th>Cur.</th>
                                <th>Curso</th>
                                <th>Ciclo</th>
                                <th>Créd.</th>
                                <th>Tipo</th>
                                <th>Docente</th>
                                <th>Estado</th>
                                <th>Justificacion</th>
                                <!--th>Departamento</th-->
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="carga in cargas">
                                <td>@{{ carga.n}}</td>
                                <td>@{{ carga.curso.codigo}}</td>
                                <td>@{{ carga.curso.curricula}}</td>
                                <td>@{{ carga.curso.nombre}}</td>
                                <td>@{{ carga.curso.ciclo.romano}}</td>
                                <td>@{{ carga.curso.numero_creditos}}</td>
                                <td>@{{ carga.curso.tipo}}</td>
                                <td>@{{ carga.docente.nombre_completo}}</td>
                                <td class="text-center">
                                    <div v-if="carga.no_presencial" class="label label-success text-uppercase">No
                                        presencial
                                    </div>
                                    <div v-else class="label label-danger">Presencial</div>
                                </td>
                                <td>
                                    <textarea type="text" class="form-control" id="justificacion" name="justificacion"
                                                  v-model="carga.justificacion"></textarea>
                                </td>
                                <!--td>@{{ curso.>departamento->nombre}}</td-->
                                <td class="text-center" v-if="carga.justificacion.length > 10">
                                    <button v-if="!carga.no_presencial" class="btn btn-bordered-info btn-xs btn-labeled fa fa-check" @click="marcar(carga)">
                                        Marcar como NO presencial
                                    </button>
                                    <button v-else class="btn btn-bordered-danger btn-xs btn-labeled fa fa-remove" @click="quitar(carga)">Quitar marca</button>
                                </td>
                                <td v-if="carga.justificacion.length>0 && carga.justificacion.length < 10">
                                    La justififación es muy corta
                                </td>
                                <td v-if="carga.justificacion.length <= 0">
                                    Debe ingresar una justificacion
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#app",
            data: {
                escuela_id: '{{$escuela->id}}',
                semestre_id: '{{$semestre}}',
                cargas: []
            },
            ready: function () {
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos() {
                    this.$http.get('/api/escuela/' + this.escuela_id + '/no_presenciales/' + this.semestre_id).then(function (response) {
                        this.cargas = response.data.cargas;
                    });
                },
                marcar(carga) {
                    this.$http.post('/api/escuela/' + this.escuela_id + '/no_presenciales', {
                        carga_id: carga.id,
                        justificacion: carga.justificacion
                    }).then(function (response) {
                        carga.no_presencial = true;
                    });
                },
                quitar(carga) {
                    this.$http.delete('/api/escuela/' + this.escuela_id + '/no_presenciales/' + carga.id).then(function (response) {
                        carga.no_presencial = false;
                        carga.justificacion = '';
                    });
                },
                iniciarTabla() {
                    $("#tabla_silabos").DataTable();
                }
            }
        });
    </script>
@endsection