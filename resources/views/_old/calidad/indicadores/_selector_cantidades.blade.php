<q-dialog v-model="{{isset($model)?$model:'editando'}}">
    <q-card>
        <q-card-section>
            <div class="row q-col-gutter-md">
                <div class="col-12">
                    <div class="text-h5">Modificar datos del indicador</div>
                </div>
                <div class="col-12">
                    <q-input square outlined dense label="Objetivo" v-model="indicador.objetivo"></q-input>
                </div>
                <div class="col-4">
                    <q-input square outlined dense label="Mínimo" v-model.number="indicador.minimo"></q-input>
                </div>
                <div class="col-4">
                    <q-input square outlined dense label="Satisfactorio" v-model.number="indicador.satisfactorio"></q-input>
                </div>
                <div class="col-4">
                    <q-input square outlined dense label="Sobresaliente" v-model.number="indicador.sobresaliente"></q-input>
                </div>
            </div>
        </q-card-section>
        <q-separator></q-separator>
        <q-card-actions>
            <q-btn label="Guardar" icon="save" @click="actualizar" color="primary" flat></q-btn>
        </q-card-actions>
    </q-card>
</q-dialog>