@extends('layouts.calidad.app')
@section('title')

	<div class="fit q-header--bordered">
		<div class="q-px-md">
			<div class="text-h5 text-weight-bold">
				Resultados y metas
			</div>
			<q-tabs v-model="tab"  align="left"active-color="primary">
				<q-tab name="listado" label="Listado"></q-tab>
				<q-tab name="agregar" label="Agregar"></q-tab>
			</q-tabs>
		</div>
	</div>
	<q-toolbar>
		<q-toolbar-title>
			Resultados y metas
		</q-toolbar-title>
	</q-toolbar>
	<q-toolbar class="q-header--bordered">
		<q-tabs v-model="tab">
			<q-tab name="listado" label="Listado"></q-tab>
			<q-tab name="agregar" label="Agregar"></q-tab>
		</q-tabs>
	</q-toolbar>


	<q-toolbar>
		<div class="text-h5 text-weight-medium">
			Resultados y metas
		</div>
	</q-toolbar>
	<q-toolbar class="q-header--bordered">
		<q-tabs v-model="tab" active-color="primary">
			<q-tab name="listado" label="Listado"></q-tab>
			<q-tab name="agregar" label="Agregar"></q-tab>
		</q-tabs>
	</q-toolbar>

@endsection
@section('content')
	<div class="row justify-start items-center">
		<div class="col-12 col-sm-8 col-md-6">
			<q-card flat>
				<q-card-section>
					<div class="text-h5">Resultados y metas</div>
				</q-card-section>
				<q-card-section>
					<div class="row q-col-gutter-sm">
						<div class="col-12">
							<q-input label="Código" name="codigo" v-model="form.codigo" bordered required></q-input>
						</div>
						<div class="col-12">
							<q-input label="Nombre" name="nombre" v-model="form.nombre" filled required></q-input>
						</div>
						<div class="col-12">
							<q-input type="number" label="Meta" name="meta" v-model="form.meta" outlined required></q-input>
						</div>
					</div>
				</q-card-section>
				<q-separator inset></q-separator>
				<q-card-actions align="right">
					<q-btn flat color="primary" icon="save" label="Guardar"></q-btn>
				</q-card-actions>
			</q-card>
		</div>
	</div>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            data: {
                tab: 'listado',
                form: {
                    codigo: ''
                }
            }
        });
	</script>
@endsection