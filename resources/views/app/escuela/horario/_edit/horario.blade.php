<td class="text-center">
    <span class="badge bg-success" v-if="hora_12">@{{ i + 7 }}:00 - @{{ i + 8 }}:00</span>
    <span class="badge bg-success" v-if="!hora_12">
        @{{ i + 7 > 12 ? i - 5 + ':00' : i + 7 + ':00' }} - @{{ i + 7 > 11 ? (i - 4 + ':00' + 'pm') : ((i + 8 + ':00') + ((i + 8 >= 12) ? 'pm' : 'am')) }}
    </span>
</td>
<td v-for="j in 6" class="text-center pad-no"
    :class="{ 'bg-dark': !horarios[i + 1 + 15 * j], 'bg-trans-dark': horarios[i + 1 + 15 * j] && !horarios[i + 1 + 15 * j][0]['disponible'] }">
    <horario v-for="(hora, index) in (horarios[i+1 + 15*j] || [])"
             :key="index"
             :indice="index" :escuela="escuela.id" :mostrar="mostrar_todo"
             :horario="hora" :seccion="selecciones.seccion" :admin="is_admin"
             :ambiente="selecciones.ambiente.codigo"></horario>
</td>
