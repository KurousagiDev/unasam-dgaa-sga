<template>
    <td v-for="detalle in variable.detalles">{{detalle.variable}}</td>
</template>
<script>
    export default{
        props: ['variable']
    }
</script>