<template>
    <div class="toolbar">
        <div class="table-toolbar-left">
            <button class="btn btn-primary btn-labeled fa fa-plus" v-on:click.prevent="agregarFila(datos, tipo)">
                Agregar familiar
            </button>
        </div>
    </div>
    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>Apellidos y Nombres</th>
            <th>Parentesco</th>
            <th>Lugar de Nacimiento</th>
            <th>Edad</th>
            <th>Estado Civil</th>
            <th>Grado Instrucción</th>
            <th>Ocupación</th>
            <th>Centro de Trabajo</th>
            <th>Ingresos</th>
            <th>Control</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="familiar in datos">
            <td>
                <div class="form-group" :class="{'has-error': !familiar.nombre_completo}">
                    <input type="text" class="form-control" v-model="familiar.nombre_completo"
                           placeholder="Nombre completo"
                          required>
                </div>
            </td>
            <td>
                <div class="form-group">
                    <select v-model="familiar.parentesco" class="form-control">
                        <option value="Padre" v-if="tipo == 1" selected>Padre</option>
                        <option value="Madre" v-if="tipo == 1">Madre</option>
                        <option value="Hermano" v-if="tipo == 1">Hermano</option>
                        <option value="Hermana" v-if="tipo == 1">Hermana</option>
                        <option value="Esposo" v-if="tipo == 2">Esposo</option>
                        <option value="Esposa" v-if="tipo == 2" selected>Esposa</option>
                        <option value="Hijo" v-if="tipo == 2">Hijo</option>
                        <option value="Hija" v-if="tipo == 2">Hija</option>
                    </select>
                </div>
            </td>
            <td>
                <div class="form-group" :class="{'has-error': !familiar.lugar_nacimiento}">
                    <input type="text" class="form-control" v-model="familiar.lugar_nacimiento"
                           placeholder="Lugar nacimiento" required>
                </div>
            </td>
            <td>
                <div class="form-group" :class="{'has-error': !familiar.edad}">
                    <input type="number" class="form-control" v-model="familiar.edad" placeholder="Edad">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <select class="form-control" id="estado_civil" v-model="familiar.estado_civil"
                            placeholder="Estado civil">
                        <option selected>Soltero</option>
                        <option>Casado</option>
                        <option>Divorciado</option>
                        <option>Viudo</option>
                    </select>
                </div>
            </td>
            <td>
                <div class="form-group" :class="{'has-error': !familiar.grado_instruccion}">
                    <input type="text" class="form-control" v-model="familiar.grado_instruccion"
                           placeholder="Grado instruccion">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="familiar.ocupacion" placeholder="Ocupacion">
                </div>
            </td>
            <td>
                <div class="form-group">
                    <input type="text" class="form-control" v-model="familiar.centro_trabajo"
                           placeholder="Centro trabajo">
                </div>
            </td>
            <td>
                <div class="form-group" :class="{'has-error': !familiar.ingresos}">
                    <input type="number" step="0.1" class="form-control" v-model="familiar.ingresos"
                           placeholder="Ingresos">
                </div>
            </td>
            <td>
                <i class="fa fa-trash btn btn-danger" v-on:click="destroy(familiar)"></i>
            </td>
        </tr>
        </tbody>
    </table>
</template>
<script>
    export default{
        props: ['datos', 'tipo'],
        methods: {
            agregarFila: function (datos, tipo) {
                console.log(tipo);
                datos.push({
                    nombre_completo: '',
                    parentesco: '',
                    lugar_nacimiento: '',
                    edad: '',
                    estado_civil: 'Soltero',
                    grado_instruccion: 'Secundaria',
                    ocupacion: '',
                    centro_trabajo: '',
                    ingresos: '',
                    tipo: tipo
                });
            },
            destroy: function (familiar) {
                this.datos.$remove(familiar);
            }
        }
    }
</script>
<style>
    td {
        padding-bottom: 0px;
    }
</style>