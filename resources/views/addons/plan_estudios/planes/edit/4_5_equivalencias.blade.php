@extends('layouts.addons.plan_estudios.app')
@section('title')
<div class="row">
    <div class="col-xs-10">
        <h1 class="page-header text-overflow">Plan de estudios</h1>
    </div>
    <div class="col-xs-2">
         <ui-button buttonType="a" style="width: 100%; height: 4rem; font-size: 1.2rem" size="small"
                   href="{{ route('plan_estudios.plan.edit', [$plan]) }}"
                   type="primary" color="default" raised>Atrás
        </ui-button>
    </div>
</div>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="curricula" class="control-label">Curricula</label>
                                <select class="form-control" id="curricula" name="curricula"
                                        v-model="curricula_equivalente">
                                    @foreach($curriculas as $curricula)
                                        <option value="{{$curricula->Curricula}}">{{$curricula->Curricula }}
                                            - {{encode($curricula->Descripcion)}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label">&nbsp;</label><br>
                                <button class="btn btn-info btn-labeled fa fa-plus" @click="obtenerDatos">Seleccionar
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Esta currícula</h5>
                        </div>
                        <div class="col-md-6">
                            <h5>Currícula equivalente</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Tipo</th>
                                    <th>Créd</th>
                                    <th>HT</th>
                                    <th>HP</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="c in cursos" @mouseover="resaltaEquivalencias(c)"
                                    @mouseleave="quitaEquivalenciasResaltadas"
                                    :class="{'bg-success': c.seleccionado, 'bg-primary': c.equivalente}">
                                    <td class="nowrap">@{{ c.codigo }}</td>
                                    <td>@{{ c.nombre }}</td>
                                    <td>@{{ c.tipo_curso }}</td>
                                    <td>@{{ c.numero_creditos }}</td>
                                    <td>@{{ c.horas_teoria }}</td>
                                    <td>@{{ c.horas_practica }}</td>
                                    <td>
                                        <button class="btn btn-flat-primary btn-hover-primary btn-xs"
                                                @click="seleccionar(c)" v-if="!c.seleccionado">Editar
                                        </button>
                                        <button v-else class="btn btn-danger btn-danger btn-xs" @click="deseleccionar(c)">Quitar selección</button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered table-condensed">
                                <thead>
                                <tr>
                                    <th></th>
                                    <th>Código</th>
                                    <th>Curso</th>
                                    <th>Tipo</th>
                                    <th>Créd</th>
                                    <th>HT</th>
                                    <th>HP</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="c2 in cursos_equivalentes"
                                    :class="{'bg-success': c2.seleccionado, 'bg-primary': c2.equivalente}">
                                    <td>
                                        <button class="btn btn-flat-primary btn-hover-primary btn-xs btn-labeled"
                                                :disabled="c2.loading"
                                                @click="agregarEquivalencia(c2)" v-if="!c2.seleccionado">
                                            <i class="btn-label fa fa-plus"></i> Agregar
                                        </button>
                                        <button class="btn btn-danger btn-xs btn-labeled"
                                                :disabled="c2.loading"
                                                @click="eliminarEquivalencia(c2)" v-else>
                                            <i class="btn-label fa fa-close"></i> Quitar
                                        </button>
                                    </td>
                                    <td class="nowrap">@{{ c2.codigo }}</td>
                                    <td>@{{ c2.nombre }}</td>
                                    <td>@{{ c2.tipo_curso }}</td>
                                    <td>@{{ c2.numero_creditos }}</td>
                                    <td>@{{ c2.horas_teoria }}</td>
                                    <td>@{{ c2.horas_practica }}</td>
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
@section('js')

    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script>
        Vue.component('v-select', VueSelect.VueSelect);
        new Vue({
            el: "#main_app",
            data: {
                plan: {
                    cursos: []
                },
                curso_seleccionado: {id: 0},
                curricula_equivalente: '{{$curricula_equivalente}}',
                cursos: [],
                cursos_equivalentes: [],
                equivalencias: [],
                loading: false,
                filtro: '',
            },
            mounted: function () {
                $("#panel").niftyOverlay();
                this.obtenerDatos();
            },
            methods: {
                obtenerDatos: function () {
                    $("#panel").niftyOverlay('show');
                    this.$http.get('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/equivalencias', {
                        params: {
                            curricula_equivalente: this.curricula_equivalente
                        }
                    }).then(function (response) {
                        this.plan = response.data.plan;
                        this.cursos = response.data.cursos;
                        this.cursos_equivalentes = response.data.cursos_equivalentes;
                        this.equivalencias = response.data.equivalencias;
                        $("#panel").niftyOverlay('hide');
                    });
                },
                quitar: function (arreglo, index) {
                    this.plan[arreglo].splice(index, 1);
                },
                seleccionar: function (curso) {
                    this.curso_seleccionado = curso;
                    for (let i in this.cursos) {
                        this.cursos[i].seleccionado = false;
                    }
                    curso.seleccionado = true;

                    let equi = this.equivalencias.filter(function (e) {
                        return e.curso_id == curso.id;
                    });
                    let equi_array = _.map(equi, 'curso_equivalente');
                    for (let i in this.cursos_equivalentes) {
                        if (equi_array.includes(this.cursos_equivalentes[i].id)) {
                            this.cursos_equivalentes[i].seleccionado = true;
                        } else {
                            this.cursos_equivalentes[i].seleccionado = false;
                        }
                    }

                },
                deseleccionar: function (curso) {
                    this.curso_seleccionado = {id: 0};
                    for (let i in this.cursos) {
                        this.cursos[i].seleccionado = false;
                    }
                   this.quitaEquivalenciasResaltadas();
                },
                resaltaEquivalencias: function (curso) {
                    let c = this.equivalencias;
                    curso.equivalente = true;
                    let equi = this.equivalencias.filter(function (e) {
                        return e.curso_id == curso.id;
                    });
                    let equi_array = _.map(equi, 'curso_equivalente');
                    for (let i in this.cursos_equivalentes) {
                        if (equi_array.includes(this.cursos_equivalentes[i].id)) {
                            this.cursos_equivalentes[i].equivalente = true;
                        } else {
                            this.cursos_equivalentes[i].equivalente = false;
                        }
                    }


                },
                quitaEquivalenciasResaltadas: function () {
                    let c = this.equivalencias;
                    for (let i in this.cursos) {
                        this.cursos[i].equivalente = false;
                    }
                    for (let i in this.cursos_equivalentes) {
                        this.cursos_equivalentes[i].equivalente = false;
                    }
                },
                agregarEquivalencia: function (curso) {
                    curso.loading = true;
                    this.$http.post('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/equivalencias', {
                        curso_id: this.curso_seleccionado.id,
                        curso_equivalente_id: curso.id
                    }).then(function (response) {
                        curso.loading = false;
                        this.equivalencias = response.data.equivalencias;
                        curso.seleccionado = true;
                        //this.seleccionar_simple(curso);

                    });
                },
                eliminarEquivalencia: function (curso) {
                    curso.loading = true;
                    this.$http.delete('/api/plan_estudios/plan/' + '{{$plan->id}}' + '/equivalencias', {
                        params: {
                            curso_id: this.curso_seleccionado.id,
                            curso_equivalente_id: curso.id
                        }
                    }).then(function (response) {
                        curso.loading = false;
                        this.equivalencias = response.data.equivalencias;
                        curso.seleccionado = false;
                    });
                }
            },
            watch: {
                curricula_equivalente(e) {
                    // alert(e);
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