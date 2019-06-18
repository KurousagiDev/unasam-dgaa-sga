<div class="row q-gutter-md">
    <div class="col-md-9">
        <q-field label="Nombres y apellidos" stack-label>
            <template v-slot:control>
                <div class="self-center full-width no-outline" tabindex="0">@{{ alumno.NombreCompleto }}</div>
            </template>
        </q-field>
    </div>
    <div class="col-md-3">
        <q-input type="date" label="Fecha de nacimiento" v-model="alumno.FechaNacimiento" required></q-input>
    </div>
    <div class="col-md-3">
        <q-select label="Sexo" emit-value map-options square
                  :options="[{value: '0', label: 'Femenino'},{value: '1', label: 'Masculino'}]"
                  v-model="alumno.Varon"></q-select>
    </div>
    <div class="col-md-4">
        <q-input label="Lugar de nacimiento" v-model="ficha.lugar_nacimiento" required></q-input>
    </div>
    <div class="col-md-4">
        <q-input label="Dirección" v-model="alumno.Direccion" required></q-input>
    </div>
    <div class="col-md-4">
        <q-input label="Teléfono" v-model="alumno.Telefono" required></q-input>
    </div>
    <div class="col-md-4">
        <q-input label="Celular" v-model="alumno.Celular" required></q-input>
    </div>
    <div class="col-md-4">
        <q-input label="Email" v-model="alumno.Email" required></q-input>
    </div>
    <div class="col-md-5">
        <q-input label="Persona a contactar en caso de emergencia" v-model="ficha.persona_contacto" required></q-input>
    </div>
    <div class="col-md-3">
        <q-input label="Telefono de contacto" v-model="ficha.telefono_contacto" required></q-input>
    </div>
    <div class="col-md-12">
        <div class="text-subtitle1">Situación familiar</div>
    </div>
    <div class="col-md-12">
        <div class="btn-group">
            <q-btn icon="add" color="primary" size="sm" @click="agregarFamiliar">Agregar familiar</q-btn>
        </div>
    </div>
    <div class="col-md-12">
        <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
            <table class="q-table">
                <thead>
                <tr>
                    <th>Familiar</th>
                    <th>Nivel de instrucción</th>
                    <th>Idiomas</th>
                    <th>Telefono</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(familiar, index) in ficha.familiares">
                    <td>
                        <q-select outlined square dense :options="['Padre','Madre','Hermano(a)','Otro']"
                                  v-model="familiar.nombre_familiar"></q-select>
                    </td>
                    <td>
                        <q-select v-model="familiar.nivel_instruccion_id" :options="niveles" option-value="id"
                                  option-label="nombre" :options-dense="true" emit-value map-options outlined dense
                                  square></q-select>
                    </td>
                    <td>
                        <q-select v-model="familiar.idiomas" :options="idiomas"
                                  option-value="id" option-label="nombre" :options-dense="true"
                                  emit-value map-options outlined dense square multiple></q-select>
                    </td>
                    <td>
                        <q-input v-model="familiar.telefono" dense></q-input>
                    </td>
                    <td>
                        <q-select emit-value map-options outlined square dense
                                  :options="[{value: 0, label: 'Fallecido'},{value: 1, label: 'Vivo'}]"
                                  v-model="familiar.vivo"></q-select>
                    </td>
                    <td class="text-center" style="vertical-align: middle">
                        <q-btn color="negative" icon="close" flat size="sm" dense label="Eliminar"
                               @click="ficha.familiares.splice(index, 1)"></q-btn>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <q-input type="number" label="Hermanos" v-model="ficha.hermanos" required></q-input>
    </div>
</div>