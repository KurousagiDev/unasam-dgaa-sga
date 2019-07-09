<div class="row q-col-gutter-md">
    <div class="col-md-6 col-xs-12">
        <q-select label="Escuela" v-model="escuela_id"
                  :options="escuelas" option-value="id" option-label="nombre" :options-dense="true"
                  emit-value map-options outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-xs-6">
        <q-select label="Semestre" v-model="semestre_id"
                  :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                  emit-value outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-xs-6">
        <q-btn @click="{{$action}}" flat color="primary">Seleccionar</q-btn>
    </div>
</div>