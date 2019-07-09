<div class="row">
    <div class="col-md-4" v-for="items in riesgos">
        <q-list bordered separator dense>
            <q-item tag="label" v-ripple v-for="riesgo in items" v-bind:key="riesgo.id">
                <q-item-section side top>
                    <q-checkbox v-model="ficha.riesgos_aprendizaje" :val="riesgo.id"></q-checkbox>
                </q-item-section>
                <q-item-section>
                    <q-item-label>@{{ riesgo.nombre }}</q-item-label>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>