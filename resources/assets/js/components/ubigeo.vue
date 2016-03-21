<template>
    <div class="col-md-3">
        <div class="form-group">
            <select class="form-control" id="departamento_dse" v-model="ubigeo.departamento"
                    @change="fetchProvincia(ubigeo.departamento, true)">
                <option v-for="departamento in departamentos" :value="departamento.id">{{departamento.nombre}}</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !ubigeo.provincia}">
            <select class="form-control" id="provincia_dse" v-model="ubigeo.provincia"
                    @change="fetchDistrito(ubigeo.provincia, true)">
                <option v-for="(index, provincia) in provincias" :value="provincia.id" :selected="index==0">
                    {{provincia.nombre}}
                </option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group" :class="{'has-error': !distrito_id}">
            <select class="form-control" id="distrito_dse" v-model="distrito_id">
                <option v-for="distrito in distritos" :value="distrito.id">{{distrito.nombre}}</option>
            </select>
        </div>
    </div>
</template>
<style>

</style>
<script>
    export default {
        data: function () {
            return {
                ubigeo: {
                    departamento: 2,
                    provincia: 8,
                },
                distrito_id: 84,
                departamentos: [],
                provincias: [],
                distritos: [],
            }
        },
        ready: function () {
            this.fetchDepartamento();
            this.fetchProvincia(this.ubigeo.departamento, false);
            this.fetchDistrito(this.ubigeo.provincia, false);
        },
        methods: {
            fetchDepartamento: function () {
                this.$http.get('/departamento').then(function (response) {
                    this.departamentos = response.data;
                });
            },
            fetchProvincia: function (departamento, condition) {
                this.$http.get('/provincia/' + departamento).then(function (response) {
                    this.provincias = response.data;
                });

                if (condition) {
                    this.ubigeo.provincia = 0;
                    this.distrito_id = 0;
                }
            },
            fetchDistrito: function (provincia, condition) {
                this.$http.get('/distrito/' + provincia).then(function (response) {
                    this.distritos = response.data;
                });

                if (condition) {
                    this.distrito_id = 0;
                }
            }
        }
    }
</script>