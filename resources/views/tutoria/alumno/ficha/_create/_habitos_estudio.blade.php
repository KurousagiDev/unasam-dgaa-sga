<div class="row">
    <div class="col-md-6" v-for="items in habitos">
        <q-list bordered separator dense>
            <q-item>
                <q-item-section>
                    <q-item-label header>ITEMS</q-item-label>
                </q-item-section>
                <q-item-section side>
                    <q-item-label header>SÍ/NO</q-item-label>
                </q-item-section>
            </q-item>
            <q-item tag="label" v-ripple v-for="habito in items" v-bind:key="habito.id">
                <q-item-section>
                    <q-item-label>@{{ habito.nombre }}</q-item-label>
                </q-item-section>
                <q-item-section side top>
                    <q-toggle v-model="ficha.habitos_estudio" :val="habito.id" checked-icon="check"></q-toggle>
                </q-item-section>
            </q-item>
        </q-list>
    </div>
</div>