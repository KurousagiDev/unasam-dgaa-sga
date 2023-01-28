@extends('layouts.calidad.app')
@section('title')
	<q-toolbar>
		<div class="text-h5 text-weight-medium ellipsis">
			Propuesta para la medición de resultados del estudiante
			<div class="text-subtitle2  text-weight-light">@{{ escuela.nombre }}</div>
		</div>
	</q-toolbar>
	<div class="fit q-header--bordered">
		<q-tabs v-model="tab" active-color="blue" align="left">
			<q-tab name="propuesta" label="Propuesta"></q-tab>
			<q-tab name="resultados" label="Resultados"></q-tab>
		</q-tabs>
	</div>
@endsection
@section('content')
	<q-tab-panels v-model="tab" animated>
		<q-tab-panel name="propuesta" class="q-pa-none">
			<div class="q-markup-table q-table--flat q-table__container q-table--cell-separator border-bottom"
			:class="$q.dark.isActive?'q-table__card--dark q-dark q-table--dark':''">
				<div class="q-table__top relative-position row items-center">
					<div class="col-12 text-center">
						<div class="q-table__title">
							Propuesta para la medición de resultados del estudiante - @{{ escuela.nombre }}
						</div>
					</div>
				</div>
				<div class="q-table__middle scroll">
					<table class="q-table">
						<thead>
						<tr>
							<th colspan="3">CURSOS</th>
							<th :colspan="escuela.resultados.length">RESULTADOS</th>
							<th rowspan="2">SUMILLA DEL CURSO</th>
						</tr>
						<tr>
							<th>Nombre</th>
							<th>Créditos</th>
							<th>Ciclo</th>
							<th class="text-no-wrap" v-for="resultado in escuela.resultados">
								@{{ resultado.codigo }}
								<q-tooltip>@{{ resultado.nombre }}</q-tooltip>
							</th>
						</tr>
						</thead>
						<tbody>
						<tr v-for="curso in escuela.cursos">
							<td class="text-no-wrap">@{{ curso.nombre }}</td>
							<td class="text-center">@{{ curso.creditos }}</td>
							<td class="text-center">@{{ curso.ciclo }}</td>
							<td class="text-center" v-for="resultado in escuela.resultados">
								<q-checkbox dense :val="resultado.id" v-model="curso.resultados_seleccionados" @click.native="agregarResultado(curso)"></q-checkbox>
								
								<q-tooltip>@{{ resultado.codigo }}</q-tooltip>
							</td>
							<td style="font-size: 10px">
								<div class=" ellipsis-3-lines">
									@{{ curso.sumilla }}
								</div>
							</td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</q-tab-panel>
		<q-tab-panel name="resultados">
			<div class="text-h6">Resultados asignados</div>
			<q-list bordered separator>
				<q-item v-for="resultado in escuela.resultados" :key="resultado.id">
					<q-item-section avatar>
						<q-badge color="blue" text-color="white">
							@{{resultado.codigo}}
						</q-badge>
					</q-item-section>
					<q-item-section>
						<q-item-label>@{{resultado.nombre}}</q-item-label>
						<q-item-label caption>@{{resultado.descripcion}}</q-item-label>
					</q-item-section>
				</q-item>
			</q-list>
		</q-tab-panel>
	</q-tab-panels>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                agregando: false,
                editando: false,
                tab: 'propuesta',
                escuela: {
                    nombre: 'Escuela',
                    resultados: []
                }
            },
            created: function () {
                this.fetch();
                this.active_menu = 'capstone_index';
            },
            methods: {
                fetch: function () {
                    this.loading = true;
                    this.$http.get('/calidad/capstone/' + {{$id}}).then(function (response) {
                        this.escuela = response.data.escuela;
                        this.loading = false;
                    });
                },
                agregarResultado: function (curso) {
                    this.loading = true;
                    this.$http.patch('/calidad/capstone/' + curso.id, {
                        resultados_seleccionados: curso.resultados_seleccionados
					}).then(function (response) {
                        curso.resultados_seleccionados = response.data.resultados_seleccionados;
                        this.loading = false;
                    }).catch(function(){
                        this.fetch();
                        this.$q.notify({
                            message: 'No se pudo guardar',
                            color: 'negative'
						})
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
                        this.$http.delete('/calidad/resultados/' + id).then(function (response) {
                            this.fetch();
                            this.loading = false;
                        });
                    });
                }
            }
        });
	</script>
@endsection