<template>
    <td :colspan="variable.detalles.length" style="padding: 2px; vertical-align: middle"
        v-if="variable.detalles.length>0">{{variable.descripcion}}
    </td>
    <td rowspan="2" style="padding: 2px; vertical-align: middle">{{variable.variable}}</td>
</template>
<script>
    export default{
        props: ['variable']
    }
</script>