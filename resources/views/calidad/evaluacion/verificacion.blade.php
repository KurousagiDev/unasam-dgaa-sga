@extends('layouts.calidad.app')
@section('title')
	<q-toolbar class="q-header--bordered q-gutter-sm">
		<div class="text-h5 text-weight-medium">
			Evaluación de verificación
			<div class="text-subtitle2  text-weight-light" v-if="alumno.id !== 0">@{{ alumno.nombre_completo }}, @{{ alumno.codigo }}</div>
		</div>
		<q-space></q-space>
		<q-btn label="Ver resumen" flat color="primary" @click="viendo_resumen = !viendo_resumen"></q-btn>
		<q-btn icon="menu" color="primary" @click="rightDrawerOpen = !rightDrawerOpen" dense></q-btn>
	</q-toolbar>
	<div class="fit q-header--bordered">
		<q-tabs v-model="tab" active-color="blue" align="left">
			<q-tab v-for="resultado in curso.resultados" :key="resultado.id" :name="resultado.codigo" :label="'(' + resultado.codigo + ') ' + resultado.nombre"></q-tab>
		</q-tabs>
	</div>
@endsection
@section('content')
	<q-tab-panels v-model="tab" animated>
		<q-tab-panel v-for="resultado in curso.resultados" :name="resultado.codigo" :key="resultado.id" class="q-pa-none">
			<div v-if="alumno.id !== 0" class="q-markup-table q-table--flat q-table--dense q-table__container q-table--cell-separator border-bottom"
			:class="$q.dark.isActive?'q-table__card--dark q-dark q-table--dark':''">
					<div class="q-table__top relative-position row items-center">
						<div class="col-12 text-center">
							<div class="q-table__title">
								REGISTRO DE MEDICIÓN DEL RESULTADO [@{{ resultado.codigo }}] @{{ resultado.nombre }}
							</div>
						</div>
					</div>
					<div class="q-table__middle scroll" v-if="!viendo_resumen">
						<table class="q-table border-bottom">
							<thead>
							<tr>
								<th rowspan="2">N°</th>
								<th rowspan="2">Código</th>
								<th rowspan="2">Estudiante
								<th class="text-center bg-blue-grey-3 text-no-wrap" width="5%"  v-for="criterio in resultado.criterios">@{{ criterio.codigo }}
									<q-tooltip>@{{ criterio.nombre }}</q-tooltip></th>
								<th rowspan="2">Recomendaciones</th>
							</tr>
							<tr>
								<th class="text-center text-no-wrap" width="5%"  v-for="criterio in resultado.criterios">
									@{{ calculaPromedioCriterio(resultado, criterio) }}
								</th>
							</tr>
							</thead>
							<tbody>
							<tr v-for="(alumno, index) in alumnos" :key="alumno.id">
								<td>@{{ index + 1 }}</td>
								<td>@{{ alumno.codigo }}</td>
								<td>@{{ alumno.nombre_completo }}</td>
								<td style="padding: 0" v-for="criterio in resultado.criterios">
									<q-input mask="#"dense square v-model.lazy="resultado.notas[criterio.id + '-' + alumno.id].valor" required hide-bottom-space
											 input-class="text-center"
											 @change="actualizaNota(resultado.notas[criterio.id + '-' + alumno.id])"
											 :rules="[val => (val >= 0 && val <= 3)]"
									></q-input>
								</td>
								<td style="padding: 0">
									<q-input dense square name="recomendaciones" v-model="alumno.recomendacion" filled required hide-bottom-space></q-input>
								</td>
							</tr>
							</tbody>
						</table>
					</div>
					<div class="q-table__middle scroll" v-else>
						<table class="q-table border-bottom">
							<thead>
							<tr>
								<th>N°</th>
								<th>Código</th>
								<th>Estudiante
								<th class="text-center bg-blue-grey-3 text-no-wrap" width="5%"  v-for="criterio in resultado.criterios">@{{ criterio.codigo }}
									<q-tooltip>@{{ criterio.nombre }}</q-tooltip></th>
							</tr>
							</thead>
							<tbody>
							<tr v-for="(alumno, index) in alumnos" :key="alumno.id">
								<td>@{{ index + 1 }}</td>
								<td>@{{ alumno.codigo }}</td>
								<td>@{{ alumno.nombre_completo }}</td>
								<td class="text-center" v-for="criterio in resultado.criterios">
									@{{ calculaResumen(resultado.notas[criterio.id + '-' + alumno.id].valor) }}
								</td>

							</tr>
							<tr>
								<td class="bg-white" colspan="3"></td>
								<td :class="calculaPromedioCriterioNumero(resultado, criterio) >= 70?'bg-green-3':'bg-red-3' " class="text-center text-no-wrap" width="5%"  v-for="criterio in resultado.criterios">
									@{{ calculaPromedioCriterio(resultado, criterio) }}
								</td>
							</tr>
							<tr>
								<td colspan="3" class="text-right">META</td>
								<td class="text-center bg-grey-3 text-no-wrap" width="5%"  v-for="criterio in resultado.criterios">
									70%
								</td>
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
		<q-item v-for="criterio in resultadoActivo.criterios" :key="criterio.id" clickable v-ripple>
			<q-item-section>
				<q-item-label class="ellipsis-2-lines" caption>@{{ criterio.nombre }}</q-item-label>
			</q-item-section>
			<q-item-section side top>
				<q-badge :label="criterio.codigo"></q-badge>
			</q-item-section>
		</q-item>
	</q-list>
@endsection
@section('css')
	<style>
        th {
            background-color: #DDD !important;
        }
	</style>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                viendo_resumen: false,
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
                notas: [],
                columns: [
                    {name: 'codigo', label: 'Código', field: 'codigo', align: 'center', sortable: true},
                    {name: 'nombre', label: 'Nombre', field: 'nombre', align: 'left', sortable: true},
                    {name: 'descripcion', label: 'Descripción', field: 'descripcion', align: 'center', sortable: true},
                    {name: 'acciones', label: 'Acciones', field: 'meta', align: 'center'},
                ]
            },
            created: function () {
                this.fetch();
                this.active_menu = 'evaluacion_verificacion_index';
                this.rightDrawerOpen = true;
            },
            methods: {
                fetch: function () {
                    this.loading = true;
                    this.$http.get('/calidad/evaluacion/verificacion').then(function (response) {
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
                actualizaNota: function (nota) {
                    nota.loading = true;
                  /*  this.$http.post('/calidad/criterios/nota', nota).then(function (response) {
                        nota.loading = false;
                    });*/
                },
				calculaPromedioCriterio: function(resultado, criterio){
					let val = 0;
					let total = this.alumnos.length;
					for (let i in resultado.notas){
					    if (i.startsWith(criterio.id+'-')){
					        val = val + parseInt(Math.floor(resultado.notas[i].valor/2));
						}
					}
					return this.calculaPromedioCriterioNumero(resultado, criterio).toFixed(2) + '%';
				},
				calculaPromedioCriterioNumero: function(resultado, criterio){
					let val = 0;
					let total = this.alumnos.length;
					for (let i in resultado.notas){
					    if (i.startsWith(criterio.id+'-')){
					        val = val + parseInt(Math.floor(resultado.notas[i].valor/2));
						}
					}
					return (val*100/total);
				},
                calculaResumen: function (valor){
                    return parseInt(Math.floor(valor/2));
				}
            },
            computed: {
                formComputed: function () {
                    return {
                        codigo: this.form.codigo,
                        nombre: this.form.nombre,
                        descripcion: this.form.descripcion,
                    }
                },
				resultadoActivo: function(){
                    let self = this;
                    let resultado = self.curso.resultados.filter(function(c){
                        return c.codigo === self.tab;
					});

                    if(resultado.length > 0)
                        return resultado[0];

                    return {
                        criterios: []
					};
				}
            }
        });
	</script>
@endsection