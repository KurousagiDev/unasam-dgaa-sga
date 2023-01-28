<q-header elevated>
    <q-toolbar class="bg-red-9">
        <q-btn flat round @click="leftDrawerOpen = !leftDrawerOpen" aria-label="Menu" icon="menu">
        </q-btn>
        <q-toolbar-title>
            CALIDAD UNASAM
        </q-toolbar-title>
        <!--q-btn flat label="Volver al sga" type="a" href="/"></q-btn-->
        <q-btn flat round aria-label="Notificaciones" icon="notifications"></q-btn>
        <q-separator vertical inset spaced></q-separator>
        <q-btn flat round aria-label="Opciones" icon="account_circle">
            <q-menu square>
                <q-list  class="no-border">
                    <q-separator></q-separator>
                    <q-item clickable v-ripple @click="logout()"
                            v-close-menu>
                        <q-item-section>Salir</q-item-section>
                        <q-item-section avatar>
                            <q-icon name="logout"></q-icon>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-menu>
        </q-btn>
    </q-toolbar>
</q-header>