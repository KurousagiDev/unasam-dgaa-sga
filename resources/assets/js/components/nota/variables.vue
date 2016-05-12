<template>
    <td v-for="detalle in variable.detalles">{{detalle.variable}}</td>
    <td>{{variable.descripcion}}</td>
</template>
<script>
    export default{
        props: ['variable']
    }
</script>