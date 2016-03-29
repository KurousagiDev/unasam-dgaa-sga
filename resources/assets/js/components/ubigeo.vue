<template>
    <div class="col-md-3">
        <div class="form-group">
            <select class="form-control" id="departamento_dse" v-model="departamento_id"
                    @change="fetchProvincia(departamento_id, true)">
                <option v-for="(index, departamento) in departamentos" :value="departamento.id" :selected="index==1">
                    {{departamento.nombre}}
                </option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <select class="form-control" id="provincia_dse" v-model="provincia_id"
                    @change="fetchDistrito(provincia_id, true)">
                <option v-for="(index, provincia) in provincias" :value="provincia.id" :selected="index==0">
                    {{provincia.nombre}}
                </option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <select class="form-control" id="distrito_dse" v-model="distrito_id">
                <option v-for="(index, distrito) in distritos" :value="distrito.id" :selected="index==0">
                    {{distrito.nombre}}
                </option>
            </select>
        </div>
    </div>
</template>
<style>

</style>
<script>
    export default {
        props: ['departamento_id,provicia_id,distrito_id'],
        data: function () {
            return {

                departamentos: [{"id": 1, "nombre": "AMAZONAS"}, {"id": 2, "nombre": "ANCASH"}, {
                    "id": 3,
                    "nombre": "APURIMAC"
                }, {"id": 4, "nombre": "AREQUIPA"}, {"id": 5, "nombre": "AYACUCHO"}, {
                    "id": 6,
                    "nombre": "CAJAMARCA"
                }, {"id": 7, "nombre": "CALLAO"}, {"id": 8, "nombre": "CUSCO"}, {
                    "id": 9,
                    "nombre": "HUANCAVELICA"
                }, {"id": 10, "nombre": "HUANUCO"}, {"id": 11, "nombre": "ICA"}, {
                    "id": 12,
                    "nombre": "JUNIN"
                }, {"id": 13, "nombre": "LA LIBERTAD"}, {"id": 14, "nombre": "LAMBAYEQUE"}, {
                    "id": 15,
                    "nombre": "LIMA"
                }, {"id": 16, "nombre": "LORETO"}, {"id": 17, "nombre": "MADRE DE DIOS"}, {
                    "id": 18,
                    "nombre": "MOQUEGUA"
                }, {"id": 19, "nombre": "PASCO"}, {"id": 20, "nombre": "PIURA"}, {
                    "id": 21,
                    "nombre": "PUNO"
                }, {"id": 22, "nombre": "SAN MARTIN"}, {"id": 23, "nombre": "TACNA"}, {
                    "id": 24,
                    "nombre": "TUMBES"
                }, {"id": 25, "nombre": "UCAYALI"}],
                provincias: [{"id": 8, "nombre": "HUARAZ"}, {"id": 9, "nombre": "AIJA"}, {
                    "id": 10,
                    "nombre": "ANTONIO RAYMONDI"
                }, {"id": 11, "nombre": "ASUNCION"}, {"id": 12, "nombre": "BOLOGNESI"}, {
                    "id": 13,
                    "nombre": "CARHUAZ"
                }, {"id": 14, "nombre": "CARLOS FERMIN FITZCARRALD"}, {"id": 15, "nombre": "CASMA"}, {
                    "id": 16,
                    "nombre": "CORONGO"
                }, {"id": 17, "nombre": "HUARI"}, {"id": 18, "nombre": "HUARMEY"}, {
                    "id": 19,
                    "nombre": "HUAYLAS"
                }, {"id": 20, "nombre": "MARISCAL LUZURIAGA"}, {"id": 21, "nombre": "OCROS"}, {
                    "id": 22,
                    "nombre": "PALLASCA"
                }, {"id": 23, "nombre": "POMABAMBA"}, {"id": 24, "nombre": "RECUAY"}, {
                    "id": 25,
                    "nombre": "SANTA"
                }, {"id": 26, "nombre": "SIHUAS"}, {"id": 27, "nombre": "YUNGAY"}],
                distritos: [{"id": 84, "nombre": "HUARAZ"}, {"id": 85, "nombre": "COCHABAMBA"}, {
                    "id": 86,
                    "nombre": "COLCABAMBA"
                }, {"id": 87, "nombre": "HUANCHAY"}, {"id": 88, "nombre": "INDEPENDENCIA"}, {
                    "id": 89,
                    "nombre": "JANGAS"
                }, {"id": 90, "nombre": "LA LIBERTAD"}, {"id": 91, "nombre": "OLLEROS"}, {
                    "id": 92,
                    "nombre": "PAMPAS"
                }, {"id": 93, "nombre": "PARIACOTO"}, {"id": 94, "nombre": "PIRA"}, {"id": 95, "nombre": "TARICA"}]
            }
        },
        ready: function () {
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
                    this.ubigeo.provincia = '';
                    this.distrito_id = '';
                }
            },
            fetchDistrito: function (provincia, condition) {
                this.$http.get('/distrito/' + provincia).then(function (response) {
                    this.distritos = response.data;
                });

                if (condition) {
                    this.distrito_id = '';
                }
            }
        }
    }
</script>