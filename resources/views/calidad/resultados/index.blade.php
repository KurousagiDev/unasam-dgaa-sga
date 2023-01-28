@extends('layouts.calidad.app')
@section('title')
	<q-toolbar class="q-header--bordered" style="height: 100px">
		<div class="text-h5 text-weight-medium">
			Resultados y metas
		</div>
		<q-space></q-space>
		<q-btn v-if="$q.screen.xs" flat icon="add" color="primary" dense @click="agregando = true"></q-btn>
		<q-btn v-else flat color="primary" label="Agregar resultado" @click="agregando = true"></q-btn>
	</q-toolbar>
@endsection
@section('content')
	<q-table flat :data="resultados" :columns="columns" :pagination.sync="initialPagination" :loading="loading">
		<template v-slot:body-cell-codigo="props">
			<q-td :props="props">
				<q-badge size="sm" color="primary" text-color="white">
					@{{props.row.codigo}}
				</q-badge>
			</q-td>
		</template>
		<template v-slot:body-cell-acciones="props">
			<q-td :props="props">
				<q-btn icon="edit" @click="edit(props.row.id)" flat dense color="grey"></q-btn>
				<q-btn icon="delete" @click="destroy(props.row.id)" flat dense color="grey"></q-btn>
			</q-td>
		</template>
	</q-table>
	<q-dialog v-model="agregando">
		<q-card square>
			<q-card-section>
				<form @submit.prevent.stop="store">
					<div class="row q-col-gutter-sm">
						<div class="col-12">
							<q-input label="Código" name="codigo" v-model="form.codigo" outlined required @keyup.enter="store"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input label="Nombre" name="nombre" v-model="form.nombre" outlined required @keyup.enter="store"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input type="textarea" label="Descripción" name="descripcion" v-model="form.descripcion" outlined required @keyup.enter="store"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input type="number" label="Meta" name="meta" v-model="form.meta" outlined required @keyup.enter="store"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
					</div>
				</form>
			</q-card-section>
			<q-separator inset></q-separator>
			<q-card-actions align="right">
				<q-btn color="primary" flat icon="save" label="Guardar" @click="store"></q-btn>
			</q-card-actions>
		</q-card>
	</q-dialog>
	<q-dialog v-model="editando">
		<q-card square>
			<q-card-section>
				<form @submit.prevent.stop="update">
					<div class="row q-col-gutter-sm">
						<div class="col-12">
							<q-input label="Código" name="codigo" v-model="editable.codigo" outlined required @keyup.enter="update"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input label="Nombre" name="nombre" v-model="editable.nombre" outlined required @keyup.enter="update"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input type="textarea" label="Descripción" name="descripcion" v-model="editable.descripcion" outlined required @keyup.enter="update"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
						<div class="col-12">
							<q-input type="number" label="Meta" name="meta" v-model="editable.meta" outlined required @keyup.enter="update"
									 hide-bottom-space :rules="[val => !!val || '* Campo requerido']"></q-input>
						</div>
					</div>
				</form>
			</q-card-section>
			<q-separator inset></q-separator>
			<q-card-actions align="right">
				<q-btn color="primary" flat icon="save" label="Guardar cambios" @click="update"></q-btn>
			</q-card-actions>
		</q-card>
	</q-dialog>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            data: {
                loading: false,
                agregando: false,
                editando: false,
                form: {
                    codigo: '', nombre: '', descripcion: '', meta: 0
                },
                editable: {
                    id: 0, codigo: '', nombre: '', descripcion: '', meta: 0
                },
                resultados: [],
                columns: [
                    {name: 'codigo', label: 'Código', field: 'codigo', align: 'center', sortable: true},
                    {name: 'nombre', label: 'Nombre', field: 'nombre', align: 'left', sortable: true},
                    {name: 'descripcion', label: 'Descripción', field: 'descripcion', align: 'left', sortable: true},
                    {name: 'meta', label: 'Meta', field: 'meta', format: val => val + '%', align: 'center', sortable: true},
                    {name: 'acciones', label: 'Acciones', field: 'meta', align: 'center'},
                ]
            },
            created: function () {
                this.fetch();
                this.active_menu = 'resultados_index';
            },
            methods: {
                fetch: function () {
                    this.loading = true;
                    this.$http.get('/calidad/resultados').then(function (response) {
                        this.resultados = response.data;
                        this.loading = false;
                    });
                },
                store: function () {
                    this.loading = true;
                    this.$http.post('/calidad/resultados', this.form).then(function (response) {
                        this.fetch();
                        this.agregando = false;
                        this.loading = false;
                    });
                },
                edit: function (id) {
                    this.loading = true;
                    this.$http.get('/calidad/resultados/' + id).then(function (response) {
                        this.editable = response.data;
                        this.editando = true;
                        this.loading = false;
                    });
                },
                update: function () {
                    this.loading = true;
                    this.$http.patch('/calidad/resultados/' + this.editable.id, this.editable).then(function (response) {
                        this.fetch();
                        this.editando = false;
                        this.loading = false;
                    });
                },
				destroy: function(id){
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