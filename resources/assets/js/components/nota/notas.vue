<template>
    <table class="table table-bordered table-hover" style="font-size: 8px">
        <thead style="display: table-header-group;">
        <tr style="page-break-inside: avoid;  vertical-align: middle; text-align: center" class="text-bold">
            <th rowspan="2" width="3%" style="vertical-align: middle">N°</th>
            <th rowspan="2" width="8%" style="vertical-align: middle">Código</th>
            <th rowspan="2" width="200px" style="vertical-align: middle">Alumno</th>
            <th is="titulos2" v-for="variable in variables" :variable="variable">

            </th>
            <th rowspan="2" style="vertical-align: middle">Prom.</th>
            <th rowspan="2">Sust.</th>
            <th rowspan="2">P. Sust.</th>
            <th rowspan="2">Apl.</th>
            <th rowspan="2">P. Final</th>
        </tr>
        <tr style="page-break-inside: avoid;  vertical-align: middle; text-align: center" class="text-bold">
            <th is="titulos" v-for="variable in variables" :variable="variable">

            </th>
        </tr>
        </thead>
        <tbody>
        <tr style="page-break-inside: avoid;"
            is="nota" v-for="nota in notas | orderBy nota.nombre_alumno" :nota="nota" :index="$index" :docente="docente"
            :pagina="pagina">
        </tr>
        </tbody>
    </table>
</template>
<style>
    thead {
        display: table-header-group
    }

    tfoot {
        display: table-row-group
    }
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

