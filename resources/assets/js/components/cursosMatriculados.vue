<template>
    <tr v-bind:class="estadoCurso.clase">
        <td><span class="label label-success">Matriculado</span></td>
        <td>
            <div class="form-group">
                <select v-model="gruposeccion" name="secciongrupo" id="secciongrupo" class="form-control">
                    <option v-for="grupo in curso.grupos" v-bind:value="grupo|json">{{grupo.seccion + ' - ' +
                        grupo.grupo}}
                    </option>
                </select>
            </div>
        </td>
        <td>{{ curso.nombre}}</td>
        <td>{{ curso.ciclito}}</td>
        <td>{{ curso.numerocreditos}}</td>
        <td>{{ curso.tipocurso}}</td>
        <td>{{ curso.veces}}</td>
        <td>
            <button class="btn btn-xs btn-{{disponibilidadMatricula.clase}}"
                    v-on:click="manageMatricula(disponibilidadMatricula.accion)">
                {{disponibilidadMatricula.texto}}
            </button>
        </td>
    </tr>
</template>

<script>
    export default {
        props: ['curso', 'alumno', 'semestre'],

        methods: {
            manageMatricula: function ($type) {
                if ($type == 'store') {
                    this.$http.post('/alumno/' + this.alumno + '/matricula', {
                        'Curso': this.curso.id,
                        'Escuela': this.curso.escuela,
                        'Curricula': this.curso.curricula,
                        'gruposeccion': $('#secciongrupo').val(),
                        'Alumno': this.alumno,
                        'Semestre': this.semestre
                    });
                    this.curso.estoyMatriculado = 1;
                }
                else if ($type == 'destroy') {
                    this.curso.estoyMatriculado = 0;
                }
            }
        },
        computed: {
            estadoCurso: function () {
                if (!this.curso.grupos[0]) {
                    return {clase: 'info', texto: 'No aperturado'};
                }
                else if (this.curso.estoyMatriculado == 1) {
                    return {clase: 'success', texto: 'Matriculado'};
                }
                else if (this.curso.curso.ciclo.Numero - this.curso.cicloreal > 2) {
                    return {clase: 'danger', texto: 'No disponible'};
                }
                else {
                    return {clase: 'warning', texto: 'Disponible'};
                }
            },
            disponibilidadMatricula: function () {
                if (this.curso.estoyMatriculado == 1) {
                    return {clase: 'danger', texto: 'Quitar', accion: 'destroy', disabled: ''};
                }
                else if (!this.curso.grupos[0] || (this.curso.curso.ciclo.Numero - this.curso.cicloreal > 2)) {
                    return {clase: 'default btn-disabled', texto: 'No disponible', disabled: 'disabled'};
                }
                else {
                    return {clase: 'success', texto: 'Matricular', accion: 'store', disabled: ''}
                }
            }
        }
    };
</script>

<style>
    #secciongrupo {
        height: 21px;
        padding-bottom: 0px;
        padding-top: 0px;
    }
</style>
