<div class="row q-col-gutter-md">
    <div class="col-md-6 col-xs-12">
        <q-select label="Departamento académico" v-model="departamento_id"
                  :options="departamentos" option-value="id" option-label="nombre" :options-dense="true"
                  emit-value map-options outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-xs-7">
        <q-select label="Semestre" v-model="semestre"
                  :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                  emit-value outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2 col-xs-5">
        <q-btn type="a" :href="{{$ruta}}" flat color="primary">Seleccionar</q-btn>
    </div>
</div>

