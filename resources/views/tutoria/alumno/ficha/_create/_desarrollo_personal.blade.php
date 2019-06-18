<div class="row">
    <div class="col-md-6" v-for="items in desarrollos">
        <q-list bordered separator dense>
            <q-item>
                <q-item-section>
                    <q-item-label header>ITEMS</q-item-label>
                </q-item-section>
                <q-item-section side>
                    <q-item-label header>SÍ/NO</q-item-label>
                </q-item-section>
            </q-item>
            <q-item tag="label" v-ripple v-for="desarrollo in items" v-bind:key="desarrollo.id">
                <q-item-section>
                    <q-item-label>@{{ desarrollo.nombre }}</q-item-label>
                </q-item-section>
                <q-item-section side top>
                    <q-toggle v-model="ficha.desarrollos_personales" :val="desarrollo.id" checked-icon="check"></q-toggle>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>