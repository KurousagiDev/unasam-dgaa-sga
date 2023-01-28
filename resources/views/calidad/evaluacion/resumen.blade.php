@extends('layouts.calidad.app')
@section('title')
	<q-toolbar class="q-header--bordered">
		<div class="text-h5 text-weight-medium">
			Evaluación de verificación
			<div class="text-subtitle2  text-weight-light" v-if="alumno.id !== 0">@{{ alumno.nombre_completo }}, @{{ alumno.codigo }}</div>
		</div>
		<q-space></q-space>
		<q-btn icon="menu" color="primary" @click="rightDrawerOpen = !rightDrawerOpen" dense></q-btn>
	</q-toolbar>
	<div class="fit q-header--bordered">
		<q-tabs v-model="tab" active-color="blue" align="left">
			<q-tab v-for="resultado in curso.resultados" :name="resultado.codigo" :label="'(' + resultado.codigo + ') ' + resultado.nombre"></q-tab>
		</q-tabs>
	</div>
@endsection
@section('content')
	<q-tab-panels v-model="tab" animated>
		<q-tab-panel v-for="resultado in curso.resultados" :name="resultado.codigo" class="q-pa-none">
			<div v-if="alumno.id !== 0" class="q-markup-table q-table--flat q-table--dense q-table__container q-table--cell-separator border-bottom"
			:class="$q.dark.isActive?'q-table__card--dark q-dark q-table--dark':''">
				<div class="q-table__top relative-position row items-center">
					<div class="col-12 text-center">
						<div class="q-table__title">
							Plan de Assessment - INGENIERIA SANITARIA
						</div>
					</div>
				</div>
				<div class="q-table__middle scroll">
					<table class="q-table border-bottom">
						<tbody>
						<tr>
							<td class="bg-title" rowspan="3" colspan="2">Resultado del Estudiante</td>
							<td rowspan="3" colspan="3">[RE-I02] Análisis de Problemas: Identifica, formula, busca información y analiza problemas complejos de ingeniería para
								llegar a conclusiones fundamentadas usando principios básicos de matemáticas, ciencias naturales y ciencias de la ingeniería.
							</td>
							<td class="bg-title" rowspan="2">Frecuencia de medición</td>
							<td class="bg-title" rowspan="2">Meta de desempeño</td>
							<td class="bg-title" colspan="2">Desempeño logrado</td>
						</tr>
						<tr>
							<td class="bg-title">Medición I</td>
							<td class="bg-title">Medición II</td>
						</tr>
						<tr>
							<td>Semestral</td>
							<td>0.00%</td>
							<td>0.00%</td>
							<td>0.00%</td>
						</tr>
						<tr>
							<td class="bg-title" colspan="2">Escala de valoración</td>
							<td><b>0:</b> En inicio</td>
							<td colspan="2"><b>1:</b> En proceso</td>
							<td colspan="2"><b>2:</b> Esperado</td>
							<td colspan="2"><b>3:</b> Destacado</td>
						</tr>
						<tr>
							<td class="text-center" colspan="9">
								<b>Nivel de logro del resultado =</b> <span class="text-blue">(0.7*Promedio de Assessment Directo)</span> <b>+ </b> <span class="text-red">(0.3*Promedio de Assessment Indirecto))</span>
							</td>
						</tr>
						<tr>
							<td class="bg-title" colspan="3">Método de Assesment</td>
							<td class="bg-title">Med. I</td>
							<td class="bg-title">Med. II</td>
							<td class="bg-title" colspan="4">Conclusiones</td>
						</tr>
						<tr>
							<td colspan="3"><b>Assesment Directo</b></td>
							<td class="text-center"><b>@{{random()}}</b></td>
							<td class="text-center"><b> -- </b></td>
							<td rowspan="14" colspan="4" style="padding: 0">
								<q-input type="textarea" class="fit" style="height: 435px" square filled></q-input>
							</td>
						</tr>
						<tr>
							<td class="text-center"><b>Curso</b></td>
							<td class="text-center" colspan="2"><b>Criterios</b></td>
							<td class="text-center" colspan="2"><b>% de logro</b></td>
						</tr>
						<tr v-for="(criterio, index) in resultado.criterios">
							<td :rowspan="resultado.criterios.length" class="text-center" style="vertical-align: middle" v-if="index === 0">
								GESTIÓN DE RESIDUOS LÍQUIDOS II
							</td>
							<td colspan="2" class="text-left">(@{{ criterio.codigo }}) @{{ criterio.nombre }}</td>
							<td class="text-center">@{{random()}}</td>
							<td class="text-center">--</td>
						</tr>
						<tr>
							<td class="bg-title" colspan="3">Método de Assesment</td>
							<td class="bg-title">Med. I</td>
							<td class="bg-title">Med. II</td>
						</tr>
						<tr>
							<td colspan="3"><b>Assesment Indirecto</b></td>
							<td class="text-center"><b>@{{random()}}</b></td>
							<td class="text-center"><b> -- </b></td>
						</tr>
						<tr>
							<td class="text-center" colspan="2"><b>Técnica</b></td>
							<td class="text-center"><b>Instrumento</b></td>
							<td class="text-center" colspan="2"><b>% de logro</b></td>
						</tr>
						<tr>
							<td colspan="2" class="text-left">Encuesta a docentes</td>
							<td class="text-center">Cuestionario</td>
							<td class="text-center">@{{random()}}</td>
							<td class="text-center">--</td>
						</tr>
						<tr>
							<td colspan="2" class="text-left">Encuesta a empleados</td>
							<td class="text-center">Cuestionario</td>
							<td class="text-center">@{{random()}}</td>
							<td class="text-center">--</td>
						</tr>
						<tr>
							<td colspan="2" class="text-left">Encuesta a egresados</td>
							<td class="text-center">Cuestionario</td>
							<td class="text-center">@{{random()}}</td>
							<td class="text-center">--</td>
						</tr>
						<tr>
							<td class="bg-title">Periodo</td>
							<td class="bg-title">Criterios</td>
							<td class="bg-title" colspan="3">Acciones de mejora</td>
							<td class="bg-title" colspan="4">Resultados obtenidos</td>
						</tr>
						<tr v-for="(criterio, index) in resultado.criterios">
							<td class="text-center">2020-II</td>
							<td class="text-center">[@{{ criterio.codigo }}]</td>
							<td class="text-center" colspan="3" style="padding: 0"><q-input dense filled square></q-input></td>
							<td class="text-center" colspan="4" style="padding: 0"><q-input dense filled square></q-input></td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</q-tab-panel>
		<q-tab-panel name="registro">
			<div class="text-h6">Registro de verificación</div>

		</q-tab-panel>
	</q-tab-panels>
@endsection
@section('aside')
	<q-list>
		<q-item v-for="alu in alumnos" :key="alu.id" clickable v-ripple :active="isActive(alu)"
				@click="alumno = alu">
			<q-item-section>
				<q-item-label class="ellipsis">@{{ alu.codigo }}</q-item-label>
				<q-item-label class="ellipsis-2-lines" caption>@{{ alu.nombre_completo }}</q-item-label>
			</q-item-section>
		</q-item>
	</q-list>
@endsection
@section('css')
	<style>
        .bg-title {
            background-color: #DDD !important;
			font-weight: 500;
			text-align: center;
        }
	</style>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                tab: 'g',
                agregando: false,
                editando: false,
                form: {
                    codigo: '', nombre: '', descripcion: '', resultado_id: 0
                },
                editable: {
                    id: 0, codigo: '', nombre: '', descripcion: '', resultado_id: 0
                },
                alumnos: [],
                alumno: {
                    id: 0,
                    codigo: '',
                    nombre_completo: ''
                },
                curso: {
                    id: 0,
                    ciclo: '',
                    codigo: '',
                    nombre: '',
                    resultados: []
                },
                escalas: [],
                columns: [
                    {name: 'codigo', label: 'Código', field: 'codigo', align: 'center', sortable: true},
                    {name: 'nombre', label: 'Nombre', field: 'nombre', align: 'left', sortable: true},
                    {name: 'descripcion', label: 'Descripción', field: 'descripcion', align: 'center', sortable: true},
                    {name: 'acciones', label: 'Acciones', field: 'meta', align: 'center'},
                ],
				datos: {
                    directo: 0
				}
            },
            created: function () {
                this.fetch();
                this.active_menu = 'evaluacion_resumen_index';
                this.rightDrawerOpen = true;
            },
            methods: {
                fetch: function () {
                    this.loading = true;
                    this.$http.get('/calidad/evaluacion').then(function (response) {
                        this.curso = response.data.curso;
                        this.escalas = response.data.escalas;
                        this.tab = this.curso.resultados[0].codigo;
                        this.alumnos = response.data.alumnos;
                        if (response.data.alumnos.length > 0) {
                            this.alumno = response.data.alumnos[0];
                        }
                        this.loading = false;
                    });
                },
                store: function (response) {
                    this.loading = true;
                    this.$http.post('/calidad/criterios', this.formComputed).then(function (response) {
                        this.resultado.criterios.push(response.data);
                        this.agregando = false;
                        this.loading = false;
                    });
                },
				random:function(){
                    return (Math.random()*100).toFixed(2) + '%';
				},
                isActive: function (alu) {
                    if (this.alumno.id === alu.id) {
                        return true;
                    }
                    return false;
                },
                encuentraDescripcion(criterio, escala) {
                    let v = criterio.valores.find(function (c) {
                        return c.escala_id === escala.id
                    });

                    return {
                        descripcion: v.descripcion,
                        escala_id: v.escala_id
                    };
                }
            },
            computed: {
                formComputed: function () {
                    return {
                        codigo: this.form.codigo,
                        nombre: this.form.nombre,
                        descripcion: this.form.descripcion,
                    }
                }
            }
        });
	</script>
@endsection