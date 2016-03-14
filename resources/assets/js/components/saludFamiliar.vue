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
            <th width="25%">Parentesco</th>
            <th width="50%">Ocupación</th>
            <th width="15%">Ingreso económico</th>
            <th width="10%">Control</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="persona in datos">
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="persona.parentesco" placeholder="Parentesco"
                           :readonly="persona.parentesco == 'Padre' || persona.parentesco == 'Madre'">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="persona.ocupacion" placeholder="Ocupacion">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="number" step="0.01" min="0" class="form-control" v-model="persona.ingreso"
                           placeholder="Ingreso economico">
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
                    ocupacion: '',
                    ingreso: ''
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