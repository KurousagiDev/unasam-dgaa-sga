<template>
    <td :colspan="variable.detalles.length" style="vertical-align: middle" v-if="variable.detalles.length>0">{{variable.descripcion}}</td>
    <td rowspan="2" style="vertical-align: middle">{{variable.variable}}</td>
</template>
<script>
    export default{
        props: ['variable']
    }
</script>