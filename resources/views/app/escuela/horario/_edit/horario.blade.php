<td class="text-center">
    <span class="badge bg-success">@{{ periodo.inicio }} - @{{ periodo.fin }}</span>
</td>
<td v-for="j in 6" :key="'d-' + j" class="text-center pad-no"
    :class="{ 'bg-dark': !horarios[periodo.rowOffset + 15 * j], 'bg-trans-dark': horarios[periodo.rowOffset + 15 * j] && horarios[periodo.rowOffset + 15 * j][0] && !horarios[periodo.rowOffset + 15 * j][0]['disponible'] }">
    <horario v-for="(hora, index) in (horarios[periodo.rowOffset + 15 * j] || [])"
             :key="index"
             :indice="index" :escuela="escuela.id" :mostrar="mostrar_todo"
             :horario="hora" :seccion="selecciones.seccion" :admin="is_admin"
             :ambiente="selecciones.ambiente.codigo"></horario>
</td>
