<ui-button color="red" type="secondary" size="small" v-if="{{$condicion}}.nuevo"
           @click="{{$arreglo}}.splice({{$indice}}, 1)">
    Eliminar
</ui-button>
<ui-button color="red" type="secondary" size="small" v-if="!{{$condicion}}.eliminar && !{{$condicion}}.nuevo"
           @click="marcarEliminacion({{$arreglo}}, {{$indice}}, true)">
    Eliminar
</ui-button>
<ui-button color="orange" type="secondary" size="small" v-if="{{$condicion}}.eliminar && !{{$condicion}}.nuevo"
           @click="marcarEliminacion({{$arreglo}}, {{$indice}}, false)">
    Recuperar
</ui-button>