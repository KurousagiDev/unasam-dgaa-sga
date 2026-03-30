<td class="text-center text-nowrap">
    <h6 class="text-bold m-0">@{{ periodo.hora_inicio }} • @{{ periodo.hora_fin }}</h6>
</td>
<td v-for="j in 6" :key="'d-' + j" class="text-center pad-no"
    >
    <horario v-for="(hora, index) in (horarios[((j-1)*13)+periodo.id] || [])"
:key="index"
:indice="index" :escuela="escuela.id" :mostrar="mostrar_todo"
:horario="hora" :seccion="selecciones.seccion" :admin="is_admin"
:ambiente="selecciones.ambiente.codigo"></horario>

</td>