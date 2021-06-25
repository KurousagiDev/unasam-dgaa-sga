@extends('layouts.calidad.app')
@section('title')
	<q-toolbar class="q-header--bordered" style="height: 100px">
		<div class="text-h5 text-weight-medium">
			Propuesta para la medición de resultados del estudiante
		</div>
	</q-toolbar>
@endsection
@section('content')
	<q-table flat :data="escuelas" :columns="columns" :pagination.sync="initialPagination" :loading="loading">
		<template v-slot:body-cell-nombre="props">
			<q-td :props="props">
				<q-btn type="a" :href="'/calidad/modulos/capstone/' + props.row.id" color="primary" :label="props.row.nombre" flat></q-btn>
			</q-td>
		</template>
	</q-table>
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
                escuelas: [],
                columns: [
                    {name: 'nombre', label: 'Nombre', field: 'nombre', align: 'left', sortable: true},
                    {name: 'abreviatura', label: 'Abreviatura', field: 'abreviatura', align: 'left', sortable: true},
                    {name: 'resultados', label: 'Resultados', field: 'resultados_count', align: 'center', sortable: true}
                ]
            },
            created: function () {
                this.fetch();
                this.active_menu = 'capstone_index';
            },
            methods: {
                fetch: function () {
                    this.loading = true;
                    this.$http.get('/calidad/capstone').then(function (response) {
                        this.escuelas = response.data;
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