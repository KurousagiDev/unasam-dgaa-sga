<div class="row q-gutter-md">
    <div class="col-md-4">
        <q-field label="Facultad" stack-label>
            <template v-slot:control>
                <div class="self-center full-width no-outline" tabindex="0">@{{ alumno.escuela.facultad.nombre }}</div>
            </template>
        </q-field>
    </div>
    <div class="col-md-4">
        <q-field label="Escuela" stack-label>
            <template v-slot:control>
                <div class="self-center full-width no-outline" tabindex="0">@{{ alumno.escuela.nombre }}</div>
            </template>
        </q-field>
    </div>

    <div class="col-md-8">
        <q-select label="Modalidad de ingreso" v-model="alumno.ModalidadIngreso"
                  :options="modalidades_ingreso"
                  emit-value map-options outlined square>
        </q-select>
    </div>
</div>
