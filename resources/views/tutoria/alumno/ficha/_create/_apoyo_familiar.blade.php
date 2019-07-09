<div class="row">
    <div class="col-md-6" v-for="items in apoyos">
        <q-list bordered separator dense>
            <q-item tag="label" v-ripple v-for="apoyo in items" v-bind:key="apoyo.id">
                <q-item-section side top>
                    <q-checkbox v-model="ficha.apoyos_familiares" :val="apoyo.id"></q-checkbox>
                </q-item-section>
                <q-item-section>
                    <q-item-label>@{{ apoyo.nombre }}</q-item-label>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>