<q-header reveal class="bg-teal-6">
    <q-toolbar>
        <q-btn flat round @click="leftDrawerOpen = !leftDrawerOpen" aria-label="Menu" icon="menu">
        </q-btn>
        <q-avatar square>
            <img class="navbar-brand-logo" src="/images/logo.png" title="UNASAM" style="width: 30px; height: 30px">
        </q-avatar>
        <q-toolbar-title>
            Sistema de emisión de certificados UNASAM
        </q-toolbar-title>
        <q-btn flat label="Volver al sga" type="a" href="/"></q-btn>
        <q-btn flat round aria-label="Notificaciones" icon="notifications"></q-btn>
        <q-separator vertical inset spaced></q-separator>
        <q-btn flat round aria-label="Opciones" icon="account_circle">
            <q-menu>
                <q-list dense class="no-border">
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