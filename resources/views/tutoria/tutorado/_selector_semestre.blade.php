<div class="row q-gutter-md">
    <div class="col-md-2">
        <q-select label="Semestre" v-model="semestre"
                  :options="semestres" option-value="Semestre" option-label="Semestre" :options-dense="true"
                  emit-value outlined dense square>
        </q-select>
    </div>
    <div class="col-md-2">
        <q-btn type="a" :href="{{$ruta}}" flat color="primary">Seleccionar</q-btn>
    </div>
</div>
