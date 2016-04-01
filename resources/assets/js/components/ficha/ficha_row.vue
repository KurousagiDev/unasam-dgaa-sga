<template>
    <tr v-for="ficha in fichas">
        <td>{{ ficha.alumno.NombreCompleto }}</td>
        <td>{{ ficha.observaciones }}</td>
        <td>{{ ficha.semestre }}</td>
        <td>{{ ficha.estado }}</td>
        <td>{{ ficha.created_at }}</td>
        <td>{{ ficha.updated_at }}</td>
        <td></td>
    </tr>
</template>
<style>

</style>
<script>
    export default{
        props: ['fichas']
    }
</script>