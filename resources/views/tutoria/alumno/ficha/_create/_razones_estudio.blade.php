<div class="row">
    <div class="col-md-4" v-for="items in razones">
        <q-list bordered separator dense>
            <q-item tag="label" v-ripple v-for="razon in items" v-bind:key="razon.id">
                <q-item-section side top>
                    <q-checkbox v-model="ficha.razones_estudio" :val="razon.id"></q-checkbox>
                </q-item-section>
                <q-item-section>
                    <q-item-label>@{{ razon.nombre }}</q-item-label>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>