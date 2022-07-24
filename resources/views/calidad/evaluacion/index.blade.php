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
			<div v-if="alumno.id !== 0" class="q-markup-table q-table--flat q-table--flat q-table__container q-table--cell-separator border-bottom"
            :class="$q.dark.isActive?'q-table__card--dark q-dark q-table--dark':''">
					<div class="q-table__top relative-position row items-center">
						<div class="col-12 text-center">
							<div class="q-table__title">
								Evaluación de verificación
							</div>
						</div>
					</div>
					<div class="q-table__middle scroll">
						<table class="q-table border-bottom">
							<tbody>
							<tr>
								<td class="text-left bg-blue-grey-3">Estudiante</td>
								<td colspan="3"></td>
								<td class="text-left bg-blue-grey-3">Periodo académico</td>
								<td>2020-2</td>
							</tr>
							<tr>
								<td class="text-left bg-blue-grey-3">Escuela</td>
								<td>@{{ alumno.escuela.nombre }}</td>
								<td class="text-left bg-blue-grey-3">Fecha</td>
								<td></td>
								<td class="text-left bg-blue-grey-3">Ciclo académico</td>
								<td>@{{ curso.ciclo }}</td>
							</tr>
							<tr>
								<td class="text-left bg-blue-grey-3">Resultados de estudiante</td>
								<td colspan="5">
									<div class="text-body1">(@{{ resultado.codigo }}) @{{ resultado.nombre }}</div>
									<div class="text-caption">@{{ resultado.descripcion }}</div>
								</td>
							</tr>
							<tr>
								<td class="text-left bg-blue-grey-3">Método de assessment</td>
								<td colspan="5">
									Informe
								</td>
							</tr>
							</tbody>
						</table>
						<table class="q-table q-mt-md">
							<tbody>
							<tr>
								<td class="text-center bg-blue-grey-3" style="width: 25%">Criterio \ Escala</td>
								<td class="text-center bg-blue-grey-3" v-for="escala in escalas">@{{ escala.nombre }} <br> <b>(@{{ escala.valor }})</b></td>
							</tr>
							<tr v-for="criterio in resultado.criterios">
								<td class="text-left bg-blue-grey-3">(@{{ criterio.codigo }}) @{{ criterio.nombre }}</td>
								<td class="text-left" v-for="escala in escalas">
									<q-radio :label="encuentraDescripcion(criterio, escala).descripcion" :val="encuentraDescripcion(criterio, escala).escala_id" v-model="criterio.valor"></q-radio>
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
                ]
            },
            created: function () {
                this.fetch();
                this.active_menu = 'evaluacion_index';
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
                edit: function (id) {
                    this.loading = true;
                    this.$http.get('/calidad/criterios/' + id).then(function (response) {
                        this.editable = response.data;
                        this.editando = true;
                        this.loading = false;
                    });
                },
                update: function () {
                    this.loading = true;
                    this.$http.patch('/calidad/criterios/' + this.editable.id, this.editable).then(function (response) {
                        this.resultado.criterios = response.data;
                        this.editando = false;
                        this.loading = false;
                    });
                },
                destroy: function (id) {
                    this.$q.dialog({
                        title: 'Eliminar elemento',
                        message: '¿Confirma que desea eliminar el elemento seleccionado?',
                        cancel: true,
                        persistent: true,
                        ok: {
                            label: 'Eliminar',
                            color: 'negative',
                            flat: true
                        }
                    }).onOk(() => {
                        this.loading = true;
                        this.$http.delete('/calidad/criterios/' + id).then(function (response) {
                            this.fetch();
                            this.loading = false;
                        });
                    });
                },
                isActive: function (alu) {
                    if (this.alumno.id === alu.id) {
                        return true;
                    }
                    return false;
                },
				encuentraDescripcion(criterio, escala){
                    let v = criterio.valores.find(function(c){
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