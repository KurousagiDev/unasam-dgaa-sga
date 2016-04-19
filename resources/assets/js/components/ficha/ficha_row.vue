<template>
    <tr>
        <td>{{ ficha.alumno.NombreCompleto }}</td>
        <td>{{ ficha.observaciones }}</td>
        <td>{{ ficha.semestre }}</td>
        <td>{{ ficha.estado }}</td>
        <td>{{ ficha.created_at }}</td>
        <td>
            <a :href="fichaUrl"
               class="btn btn-info btn-xs btn-labeled fa fa-external-link">
                Ver ficha
            </a>
        </td>
    </tr>
</template>
<style>

</style>
<script>
    export default{
        props: ['ficha'],
        computed: {
            fichaUrl: function () {
                return '/alumno/' + this.ficha.alumno_id + '/ficha/' + this.ficha.id;
            }
        }
    }
</script>