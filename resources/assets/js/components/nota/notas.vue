<template>
    <table class="table table-bordered table-hover" style="font-size: 9px">
        <thead style="display: table-header-group;">
        <tr style="page-break-inside: avoid;  vertical-align: middle; text-align: center" class="text-bold">
            <td width="5%">N°</td>
            <td width="25%">Alumno</td>
            <td is="titulos" v-for="variable in variables" :variable="variable">

            </td>
            <td>Promedio final</td>
        </tr>
        </thead>
        <tbody>
        <tr style="page-break-inside: avoid;"
            is="nota" v-for="nota in notas" :nota="nota" :index="$index" :docente="docente">
        </tr>
        </tbody>
    </table>
</template>
<style>
    thead {display: table-header-group}
    tfoot {display: table-row-group}
</style>
<script>
    import titulos from './variables.vue';
    import nota from './notaVariable.vue';
    export default{
        props: ['notas', 'variables', 'docente'],
        components: {
            'titulos': titulos,
            'nota': nota
        }
    }
</script>