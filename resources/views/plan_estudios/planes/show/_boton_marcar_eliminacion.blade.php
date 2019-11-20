<ui-button color="red" type="secondary" size="small" v-if="!{{$condicion}}"
           @click="marcarEliminacion({{$arreglo}}, {{$indice}}, true)">
    Eliminar
</ui-button>
<ui-button color="orange" type="secondary" size="small" v-if="{{$condicion}}"
           @click="marcarEliminacion({{$arreglo}}, {{$indice}}, false)">
    Recuperar
</ui-button>