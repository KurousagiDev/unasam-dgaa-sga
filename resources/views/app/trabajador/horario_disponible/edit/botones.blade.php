<i v-if="horarios[i+1 + 15*j]['cargando']" class="fa fa-cog fa-spin fa-2x alineado-medio text-muted"></i>
<button class="btn btn-bordered-warning btn-hover-warning bord-no btn-xs btn-labeled fa fa-minus"
        v-if="!horarios[i+1 + 15*j]['cargando'] && !horarios[i+1 + 15*j]['programable']">
    No programable
</button>
<button class="btn btn-bordered-mint btn-hover-mint bord-no btn-xs btn-labeled fa fa-remove"
        @click="prohibirHora(horarios[i+1 + 15*j])"
        v-if="!horarios[i+1 + 15*j]['cargando'] && horarios[i+1 + 15*j]['programable'] && horarios[i+1 + 15*j]['disponible']">
    Prohibir
</button>
<button class="btn btn-danger btn-hover-danger  btn-xs btn-labeled fa fa-plus"
        @click="permitirHora(horarios[i+1 + 15*j])"
        v-if="!horarios[i+1 + 15*j]['cargando'] && horarios[i+1 + 15*j]['programable'] && !horarios[i+1 + 15*j]['disponible']">
    Permitir
</button>
