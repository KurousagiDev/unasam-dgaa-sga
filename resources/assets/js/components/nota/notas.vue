<template>
    <table class="table table-bordered table-hover" style="font-size: 9px">
        <thead style="display: table-header-group;">
        <tr style="page-break-inside: avoid;  vertical-align: middle; text-align: center" class="text-bold">
            <td rowspan="2" width="3%" style="vertical-align: middle">N°</td>
            <td rowspan="2" width="8%" style="vertical-align: middle">Código</td>
            <td rowspan="2" width="300px" style="vertical-align: middle">Alumno</td>
            <td is="titulos2" v-for="variable in variables" :variable="variable">

            </td>
            <td rowspan="2" style="vertical-align: middle">Promedio final</td>
        </tr>
        <tr style="page-break-inside: avoid;  vertical-align: middle; text-align: center" class="text-bold">
            <td is="titulos" v-for="variable in variables" :variable="variable">

            </td>
        </tr>
        </thead>
        <tbody>
        <tr style="page-break-inside: avoid;"
            is="nota" v-for="nota in notas | orderBy nota.nombre_alumno" :nota="nota" :index="$index" :docente="docente" :pagina="pagina">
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
    import titulos2 from './variables2.vue';
    import nota from './notaVariable.vue';
    export default{
        props: ['notas', 'variables', 'docente', 'pagina'],
        components: {
            'titulos': titulos,
            'titulos2': titulos2,
            'nota': nota
        }
    }
</script>

