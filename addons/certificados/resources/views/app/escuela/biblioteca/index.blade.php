@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Constancia de No Adeudo - Biblioteca - {{ $escuela->nombre }}
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    {{-- Selector de escuela y semestre --}}
    <q-card flat bordered class="q-mb-md">
        <q-card-section>
            @include('certificados::app.escuela._selector_escuelas', [
                'ruta' => "'/certificaciones/escuela/'+escuela_id+'/biblioteca?semestre='+semestre",
            ])
        </q-card-section>
    </q-card>

    {{-- Filtros y estadísticas --}}
    <div class="row q-col-gutter-md q-mb-md">
        <div class="col-12 col-lg-5">
            <q-card flat bordered>
                <q-card-section>
                    <div class="text-subtitle2 q-mb-sm">Estado</div>
                    <div class="row q-col-gutter-sm items-center">
                        <div class="col">
                            <q-select
                                v-model="filtros.estado"
                                :options="opcionesEstado"
                                outlined
                                dense
                                @input="cargarTramites"
                            ></q-select>
                        </div>
                        <div class="col-auto">
                            <q-btn
                                color="primary"
                                icon="refresh"
                                label="Actualizar"
                                unelevated
                                @click="cargarTramites"
                                :loading="cargando"
                            ></q-btn>
                        </div>
                    </div>
                </q-card-section>
            </q-card>
        </div>

        <div class="col-12 col-lg-7">
            <div class="row q-col-gutter-md">
                <div class="col-12 col-lg-4">
                    <q-card flat bordered>
                        <q-card-section class="text-center">
                            <div class="text-h4 text-primary">@{{ tramites.length }}</div>
                            <div class="text-caption text-grey">Total de trámites</div>
                        </q-card-section>
                    </q-card>
                </div>
                <div class="col-12 col-lg-4">
                    <q-card flat bordered>
                        <q-card-section class="text-center">
                            <div class="text-h4 text-green">@{{ tramitesConConstancia }}</div>
                            <div class="text-caption text-grey">Con constancia</div>
                        </q-card-section>
                    </q-card>
                </div>
                <div class="col-12 col-lg-4">
                    <q-card flat bordered>
                        <q-card-section class="text-center">
                            <div class="text-h4 text-orange">@{{ tramitesSinConstancia }}</div>
                            <div class="text-caption text-grey">Pendientes</div>
                        </q-card-section>
                    </q-card>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de trámites --}}
    <q-card flat bordered>
        <q-card-section class="bg-grey-2">
            <div class="text-h6">
                <q-icon name="list" size="sm" class="q-mr-sm"></q-icon>
                Trámites de certificados
            </div>
        </q-card-section>

        <q-card-section v-if="cargando" class="text-center q-pa-xl">
            <q-spinner color="primary" size="50px"></q-spinner>
            <div class="text-caption text-grey q-mt-md">Cargando trámites...</div>
        </q-card-section>

        <q-card-section v-else class="q-pa-none">
            <q-table
                :columns="columnas"
                :data="tramites"
                :filter="filtro"
                row-key="tramite_id"
                flat
                bordered
                dense
                separator="vertical"
                :pagination.sync="pagination"
            >
                <template v-slot:top-right>
                    <q-input dense debounce="300" v-model="filtro" placeholder="Buscar">
                        <template v-slot:append>
                            <q-icon name="search"></q-icon>
                        </template>
                    </q-input>
                </template>

                <template v-slot:body="props">
                    <q-tr :props="props">
                        <q-td key="alumno_id" :props="props">
                            @{{ props.row.alumno_id }}
                        </q-td>
                        <q-td key="nombre_completo" :props="props">
                            @{{ props.row.alumno && props.row.alumno.nombre_completo }}
                        </q-td>
                        <q-td key="tipo" :props="props">
                            <q-badge :color="tipoValor(props.row) === 'COMPLETO' ? 'blue' : 'purple'">
                                @{{ tipoValor(props.row) }}
                            </q-badge>
                        </q-td>
                        <q-td key="fecha_solicitud" :props="props">
                            @{{ props.row.fecha_solicitud }}
                        </q-td>
                        <q-td key="tiene_pago" :props="props">
                            <q-badge v-if="props.row.tiene_pago" color="green">
                                <q-icon name="payments" size="xs" class="q-mr-xs"></q-icon>
                                Sí
                            </q-badge>
                            <q-badge v-else color="grey">
                                No
                            </q-badge>
                        </q-td>
                        <q-td key="estado_constancia" :props="props">
                            <q-badge v-if="props.row.no_adeudo_biblioteca_emitido || props.row.no_adeudo_biblioteca_url" color="green">
                                <q-icon name="check_circle" size="xs" class="q-mr-xs"></q-icon>
                                Generado
                            </q-badge>
                            <q-badge v-else color="orange">
                                <q-icon name="pending" size="xs" class="q-mr-xs"></q-icon>
                                Pendiente
                            </q-badge>
                        </q-td>
                        <q-td key="acciones" :props="props">
                            <div class="row q-gutter-xs items-center no-wrap justify-center">
                                <q-btn
                                    color="primary"
                                    flat
                                    icon="description"
                                    :label="(props.row.no_adeudo_biblioteca_emitido || props.row.no_adeudo_biblioteca_url) ? 'Regenerar' : 'Generar'"
                                    @click="generarConstancia(props.row)"
                                    :loading="props.row.generando"
                                ></q-btn>

                                <q-btn
                                    v-if="props.row.no_adeudo_biblioteca_url"
                                    flat
                                    round
                                    icon="download"
                                    color="grey"
                                    size="sm"
                                    :href="'/constancias/verificar/' + (props.row.constancia_uuid || props.row.no_adeudo_biblioteca_url)"
                                    target="_blank"
                                >
                                    <q-tooltip>Ver/Descargar</q-tooltip>
                                </q-btn>

                                <q-btn
                                    flat
                                    round
                                    dense
                                    icon="visibility"
                                    color="grey"
                                    size="sm"
                                    @click="verDetalle(props.row)"
                                >
                                    <q-tooltip>Ver detalle</q-tooltip>
                                </q-btn>
                            </div>
                        </q-td>
                    </q-tr>
                </template>
            </q-table>
        </q-card-section>
    </q-card>

    {{-- Dialog de detalle --}}
    <q-dialog v-model="dialogDetalle">
        <q-card style="min-width: 600px">
            <q-card-section class="bg-primary text-white">
                <div class="text-h6">Detalle del trámite</div>
            </q-card-section>

            <q-card-section v-if="tramiteSeleccionado">
                <q-list bordered separator>
                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Alumno</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.alumno && tramiteSeleccionado.alumno.nombre_completo }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Código</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.alumno_id }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Tipo de certificado</q-item-label>
                            <q-item-label>
                                <q-badge :color="tipoValor(tramiteSeleccionado) === 'COMPLETO' ? 'blue' : 'purple'">
                                    @{{ tipoValor(tramiteSeleccionado) }}
                                </q-badge>
                            </q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Fecha de solicitud</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.fecha_solicitud }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Pago</q-item-label>
                            <q-item-label>
                                <q-badge v-if="tramiteSeleccionado.tiene_pago" color="green">Sí</q-badge>
                                <q-badge v-else color="grey">No</q-badge>
                            </q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Semestre</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.semestre }}</q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>

            <q-separator></q-separator>
            <q-card-actions align="right">
                <q-btn flat label="Cerrar" color="primary" v-close-popup></q-btn>
            </q-card-actions>
        </q-card>
    </q-dialog>
@endsection

@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                escuela_id: '{{ $escuela->id }}',
                semestre: '{{ $semestre }}',
                escuelas: {!! json_encode($escuelas) !!},
                semestres: {!! json_encode($semestres) !!},
                filtros: {
                    estado: 'REGISTRADO'
                },
                opcionesEstado: [
                    { label: 'Registrado', value: 'REGISTRADO' },
                    { label: 'Observado', value: 'OBSERVADO' },
                    { label: 'Todos', value: '' }
                ],
                tramites: [],
                cargando: false,
                filtro: '',
                columnas: [
                    { name: 'alumno_id', label: 'Código', field: 'alumno_id', align: 'left', sortable: true },
                    { name: 'nombre_completo', label: 'Alumno', field: 'alumno_id', align: 'left', sortable: true },
                    { name: 'tipo', label: 'Tipo', field: 'tipo', align: 'center', sortable: true },
                    { name: 'fecha_solicitud', label: 'Fecha', field: 'fecha_solicitud', align: 'center', sortable: true },
                    { name: 'tiene_pago', label: 'Pago', field: 'tiene_pago', align: 'center', sortable: true },
                    { name: 'estado_constancia', label: 'Constancia', field: 'no_adeudo_biblioteca_url', align: 'center', sortable: true },
                    { name: 'acciones', label: 'Acciones', align: 'center' }
                ],
                pagination: {
                    rowsPerPage: 15
                },
                dialogDetalle: false,
                tramiteSeleccionado: null
            },
            computed: {
                tramitesConConstancia: function() {
                    return this.tramites.filter(function(t) { return t.no_adeudo_biblioteca_emitido || t.no_adeudo_biblioteca_url; }).length;
                },
                tramitesSinConstancia: function() {
                    return this.tramites.filter(function(t) { return !t.no_adeudo_biblioteca_emitido && !t.no_adeudo_biblioteca_url; }).length;
                }
            },
            mounted: function() {
                this.cargarTramites();
            },
            methods: {
                cargarTramites: function() {
                    this.cargando = true;
                    
                    var url = '/certificaciones/escuela/' + this.escuela_id + '/biblioteca/tramites';
                    var params = Object.assign({}, this.filtros, { semestre: this.semestre });
                    
                    this.$http.get(url, { params: params }).then(function(res) {
                        this.cargando = false;
                        if (res.data.success) {
                            this.tramites = res.data.tramites.map(function(t) {
                                t.generando = false;
                                return t;
                            });
                        }
                    }).catch(function(err) {
                        this.cargando = false;
                        this.$q.notify({
                            type: 'negative',
                            message: 'Error al cargar los trámites.',
                            position: 'top'
                        });
                    });
                },
                tipoValor: function(row) {
                    if (!row || !row.tipo) return '';
                    return (typeof row.tipo === 'object' && row.tipo !== null && row.tipo.valor) ? row.tipo.valor : row.tipo;
                },
                generarConstancia: function(tramite) {
                    var self = this;
                    var nombreAlumno = (tramite.alumno && tramite.alumno.nombre_completo) || tramite.alumno_id || '';
                    
                    this.$q.dialog({
                        title: 'Generar constancia de no adeudo',
                        message: '¿Está seguro de generar la constancia de no adeudo de biblioteca para ' + nombreAlumno + '?',
                        cancel: {
                            label: 'Cancelar',
                            flat: true
                        },
                        ok: {
                            label: 'Generar',
                            color: 'primary'
                        }
                    }).onOk(function() {
                        tramite.generando = true;
                        
                        var url = '/certificaciones/escuela/' + self.escuela_id + '/biblioteca/' + tramite.tramite_id + '/generar';
                        
                        self.$http.post(url, {
                            _token: document.head.querySelector('meta[name="csrf-token"]').content
                        }).then(function(res) {
                            tramite.generando = false;
                            
                            if (res.data.success) {
                                self.$q.notify({
                                    type: 'positive',
                                    message: res.data.message,
                                    position: 'top'
                                });
                                self.cargarTramites();
                            }
                        }).catch(function(err) {
                            tramite.generando = false;
                            var msg = (err.response && err.response.data && err.response.data.message) || 'Error al generar la constancia.';
                            self.$q.notify({
                                type: 'negative',
                                message: msg,
                                position: 'top'
                            });
                        });
                    });
                },
                verDetalle: function(tramite) {
                    this.tramiteSeleccionado = tramite;
                    this.dialogDetalle = true;
                }
            }
        });
    </script>
@endsection
