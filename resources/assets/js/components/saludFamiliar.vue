<template>
    <div class="toolbar">
        <div class="table-toolbar-left">
            <button class="btn btn-primary btn-labeled fa fa-plus"
                    v-on:click.prevent="agregarFila(datos)">
                Agregar familiar
            </button>
        </div>
    </div>
    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>Parentesco</th>
            <th>Enfermedad</th>
            <th>Lugar de atención actual</th>
            <th>Gastos en tratamiento</th>
            <th>Control</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="persona in datos">
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="persona.parentesco" placeholder="Parentesco">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="persona.enfermedad" placeholder="Enfermedad">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="persona.lugar_atencion"
                           placeholder="Lugar atencion">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="number" step="0.01" min="0" class="form-control" v-model="persona.gastos_tratamiento"
                           placeholder="Gastos">
                </div>
            </td>
            <td>
                <i class="fa fa-trash btn btn-danger" v-on:click="destroyFila(datos, persona)"></i>
            </td>
        </tr>
        </tbody>
    </table>
</template>
<script>
    export default{
        props: ['datos'],
        methods: {
            agregarFila: function (object) {
                object.push({
                    parentesco: '',
                    enfermedad: '',
                    lugar_atencion: '',
                    gastos_tratamiento: 0
                });
            },
            destroyFila: function (object, field) {
                object.$remove(field);
            }
        }
    }
</script>
<style>
    td {
        padding-bottom: 0px;
    }
</style>