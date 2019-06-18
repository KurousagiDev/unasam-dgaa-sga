<q-drawer v-model="leftDrawerOpen" bordered :width="265">
    <q-list>
        <q-item-label header>Procesos</q-item-label>
        <q-item href="{{route('tutoria.departamento.tutores.index', [user()->departamentos()->first()])}}"
                clickable tag="a">
            <q-item-section avatar>
                <q-icon name="edit"></q-icon>
            </q-item-section>
            <q-item-section>
                <q-item-label>Designar tutores</q-item-label>
                <q-item-label caption></q-item-label>
            </q-item-section>
        </q-item>
        <q-item href="{{route('tutoria.escuela.tutorados.index', [user()->escuelas()->first()])}}"
                clickable tag="a">
            <q-item-section avatar>
                <q-icon name="edit"></q-icon>
            </q-item-section>
            <q-item-section>
                <q-item-label>Asignar tutores</q-item-label>
                <q-item-label caption></q-item-label>
            </q-item-section>
        </q-item>
    </q-list>
</q-drawer>
