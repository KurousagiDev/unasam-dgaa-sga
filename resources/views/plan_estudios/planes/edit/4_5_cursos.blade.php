@extends('layouts.plan_estudios.app')
@section('title')
    <h1 class="page-header text-overflow">Plan de estudios</h1>
@endsection
@section('breadcrumb')
    <li>
        <a href="{{route('plan_estudios.plan.edit', ['plan'=>$plan->id])}}">{{$plan->escuela->abreviatura}}</a>
    </li>
    <li class="active">Listado de cursos</li>
@endsection

@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-default" id="panel" data-target="#panel">
                <div class="anchor" id="areas_desempenio"></div>
                <div class="panel-heading">
                    <h3 class="panel-title">Cursos</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="codigo" class="control-label">Número</label>
                                <select class="form-control" id="codigo" name="codigo" v-model="curso.codigo">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nombre" class="control-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       v-model="curso.nombre">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="ciclo" class="control-label">Ciclo</label>
                                <select class="form-control" id="ciclo" name="ciclo" v-model="curso.ciclo">
                                    @foreach($ciclos as $ciclo)
                                        <option value="{{$ciclo->Ciclo}}">{{utf8_encode($ciclo->Descripcion)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo" class="control-label">Tipo</label>
                                <select class="form-control" id="tipo" name="tipo" v-model="curso.tipo">
                                    <option value="O">OBLIGATORIO</option>
                                    <option value="E">ELECTIVO</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="horas_teoria" class="control-label">Horas teoria</label>
                                <input type="number" step="1" class="form-control" id="horas_teoria" name="horas_teoria"
                                       v-model="curso.horas_teoria">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="horas_practica" class="control-label">Horas practica</label>
                                <input type="number" step="2" class="form-control" id="horas_practica"
                                       name="horas_practica"
                                       v-model="curso.horas_practica">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="departamento_academico" class="control-label">Departamento
                                        academico</label>
                                    <select class="form-control" id="departamento_academico"
                                            name="departamento_academico" v-model="curso.departamento_academico">
                                        @foreach($departamentos as $departamento)
                                            <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-info btn-labeled fa fa-plus" @click="agregarCurso">Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-condensed table-bordered table-small">
                                <thead>
                                <tr>
                                    <td>N°</td>
                                    <td>Código</td>
                                    <td>Curso</td>
                                    <td>Tipo</td>
                                    <td>Ciclo</td>
                                    <td>Créditos</td>
                                    <td>HT</td>
                                    <td>HP</td>
                                    <!--td>HL</td-->
                                    <td>Requisitos</td>
                                    <td></td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(curso, index) in plan.cursos">
                                    <td>@{{ index + 1 }}</td>
                                    <td>@{{ curso.codigo_original }}</td>
                                    <td>@{{ curso.nombre }}</td>
                                    <td class="text-center">@{{ curso.tipo }}</td>
                                    <td class="text-center">@{{ curso.ciclo }}</td>
                                    <td class="text-center">@{{ curso.numero_creditos }}</td>
                                    <td class="text-center">@{{ curso.horas_teoria }}</td>
                                    <td class="text-center">@{{ curso.horas_practica }}</td>
                                    <!--td class="text-center">@{{ curso.horas_laboratorio }}</td-->
                                    <td class="text-center">@{{ curso.requisitos }}</td>
                                    <td>
                                        <ui-button color="red" type="secondary" icon="remove" size="small"
                                                   @click="eliminarCurso(curso.id)">
                                            Eliminar
                                        </ui-button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <div class="pad-all text-center">
        <ui-button style="width: 100%; height: 4rem; font-size: 1.2rem;" size="large" :loading="loading" color="primary"
                   @click="guardar">Guardar
        </ui-button>
    </div>
    <hr>
    <h5 class="pad-all text-main text-uppercase text-bold">Navegación</h5>
    <div class="list-group bg-trans">
        <div class="list-group-item list-item-sm">
            <h6 class="text-uppercase">
                <div class="badge badge-success badge-icon badge-fw pull-left">4</div>
                Perfil de egreso
            </h6>
        </div>
        <div class="list-group bg-trans">
            <a href="#competencias_academicas" class="list-group-item list-item-sm">
                <span class="badge badge-primary badge-icon badge-fw pull-left"></span>
                Cursos
            </a>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    cursos: []
                },
                curso: {
                    codigo: '',
                    nombre: '',
                    ciclo: 'I',
                    tipo: 'O',
                    horas_teoria: 0,
                    horas_practica: 0,
                    horas_laboratorio: 0,
                    departamento_academico: 0,
                },
                loading: false,
                filtro: ''
            },
            mounted: function () {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/cursos').then(function (response) {
                        this.plan = response.data.plan;
                        $("#panel").niftyOverlay('hide');
                    });
                },
                eliminarCurso: function (curso_id) {
                    $("#panel").niftyOverlay('show');
                    this.$http.delete('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/cursos/'+ curso_id).then(function (response) {
                        this.obtenerDatos();
                        $("#panel").niftyOverlay('hide');
                    });
                },
                obtenerLongitudArea: function (area) {
                    let c = 0;
                    for (let i in area.competenciasespecificas) {
                        let competencia = area.competenciasespecificas[i];
                        for (let j in competencia.unidadescompetenciasespecificas) {
                            c++;
                        }
                    }
                    return c === 0 ? 1 : c;
                },
                agregarCurso: function () {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/cursos', this.curso).then(function (response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        this.obtenerDatos();
                        $.niftyNoty({
                            type: 'success', container: "floating", title: 'Completado',
                            message: 'Datos guardados', closeBtn: true, timer: 500
                        });
                    }).catch(function (response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'danger', container: "floating", title: 'Error',
                            message: 'No guardado', closeBtn: true, timer: 500
                        });
                    });
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                marcarEliminacion: function (arreglo, index, state) {
                    arreglo[index].eliminar = state;
                },
                guardar: function () {
                    this.loading = true;
                    $("#panel").niftyOverlay('show');
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/perfil_egreso', this.plan).then(function (response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        //    this.obtenerDatos();
                        $.niftyNoty({
                            type: 'success', container: "floating", title: 'Completado',
                            message: 'Datos guardados', closeBtn: true, timer: 500
                        });
                    }).catch(function (response) {
                        this.loading = false;
                        $("#panel").niftyOverlay('hide');
                        $.niftyNoty({
                            type: 'danger', container: "floating", title: 'Error',
                            message: 'No guardado', closeBtn: true, timer: 500
                        });
                    });
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        td {
            vertical-align: middle !important;
        }
    </style>
@endsection