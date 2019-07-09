<div class="row">
    <div class="col-md-4" v-for="items in pasatiempos">
        <q-list bordered separator dense>
            <q-item tag="label" v-ripple v-for="pasatiempo in items" v-bind:key="pasatiempo.id">
                <q-item-section side top>
                    <q-checkbox v-model="ficha.pasatiempos" :val="pasatiempo.id"></q-checkbox>
                </q-item-section>
                <q-item-section>
                    <q-item-label>@{{ pasatiempo.nombre }}</q-item-label>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>