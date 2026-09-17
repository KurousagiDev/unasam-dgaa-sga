@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Bandeja - Listos para Certificado
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    {{-- Selector de escuela y semestre --}}
    <q-card flat bordered class="q-mb-md">
        <q-card-section>
            <div class="row q-col-gutter-md items-end">
                <div class="col-12 col-md-4">
                    <q-select
                        v-model="escuela_id"
                        :options="escuelas"
                        option-label="nombre"
                        option-value="id"
                        emit-value
                        map-options
                        outlined
                        dense
                        label="Escuela"
                        clearable
                        @input="cargarTramites"
                    ></q-select>
                </div>
                <div class="col-12 col-md-4">
                    <q-select
                        v-model="semestre"
                        :options="semestres"
                        option-label="Semestre"
                        option-value="Semestre"
                        emit-value
                        map-options
                        outlined
                        dense
                        label="Semestre"
                        @input="cargarTramites"
                    ></q-select>
                </div>
                <div class="col-12 col-md-4">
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

    {{-- Estadísticas --}}
    <div class="row q-col-gutter-md q-mb-md">
        <div class="col-12 col-lg-3">
            <q-card flat bordered>
                <q-card-section class="text-center">
                    <div class="text-h4 text-primary">@{{ total }}</div>
                    <div class="text-caption text-grey">Total de trámites</div>
                </q-card-section>
            </q-card>
        </div>
        <div class="col-12 col-lg-3">
            <q-card flat bordered>
                <q-card-section class="text-center">
                    <div class="text-h4 text-green">@{{ listos }}</div>
                    <div class="text-caption text-grey">Listos para certificado</div>
                </q-card-section>
            </q-card>
        </div>
        <div class="col-12 col-lg-3">
            <q-card flat bordered>
                <q-card-section class="text-center">
                    <div class="text-h4 text-orange">@{{ incompletos }}</div>
                    <div class="text-caption text-grey">Incompletos</div>
                </q-card-section>
            </q-card>
        </div>
        <div class="col-12 col-lg-3">
            <q-card flat bordered>
                <q-card-section class="text-center">
                    <q-toggle
                        v-model="soloListos"
                        label="Solo listos"
                        color="green"
                        @input="cargarTramites"
                    ></q-toggle>
                </q-card-section>
            </q-card>
        </div>
    </div>

    {{-- Tabla de trámites --}}
    <q-card flat bordered>
        <q-card-section class="bg-grey-2">
            <div class="text-h6">
                <q-icon name="list" size="sm" class="q-mr-sm"></q-icon>
                Trámites - Listos para Certificado
            </div>
        </q-card-section>

        <q-card-section v-if="cargando" class="text-center q-pa-xl">
            <q-spinner color="primary" size="50px"></q-spinner>
            <div class="text-caption text-grey q-mt-md">Cargando trámites...</div>
        </q-card-section>

        <q-card-section v-else class="q-pa-none">
            <q-table
                :columns="columnas"
                :data="tramitesFiltrados"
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
                    <q-tr :props="props" :class="props.row.esta_listo ? 'bg-green-1' : ''">
                        <q-td key="alumno_id" :props="props">
                            @{{ props.row.alumno_id }}
                        </q-td>
                        <q-td key="nombre_completo" :props="props">
                            @{{ props.row.nombre_completo }}
                        </q-td>
                        <q-td key="escuela" :props="props">
                            @{{ props.row.escuela }}
                        </q-td>
                        <q-td key="curricula" :props="props">
                            @{{ props.row.curricula }}
                        </q-td>
                        <q-td key="tipo" :props="props">
                            <q-badge :color="props.row.tipo === 'TOTAL' ? 'blue' : 'purple'">
                                @{{ props.row.tipo }}
                            </q-badge>
                        </q-td>
                        <q-td key="fecha_solicitud" :props="props">
                            @{{ props.row.fecha_solicitud }}
                        </q-td>
                        <q-td key="foto" :props="props" class="text-center">
                            <q-icon 
                            flat
                            round
                            dense
                                v-if="props.row.tiene_foto" 
                                name="check" 
                                color="green" 
                                size="sm"
                            ></q-icon>
                            <q-icon 
                            flat
                            round
                            dense
                                v-else 
                                name="close" 
                                color="red" 
                                size="sm"
                            ></q-icon>
                        </q-td>
                        <q-td key="consolidado" :props="props" class="text-center">
                            <q-btn
                                v-if="props.row.tiene_consolidado"
                                flat
                                round
                                dense
                                icon="description"
                                color="green"
                                size="sm"
                                :href="'/constancias/verificar/' + props.row.consolidado_uuid"
                                target="_blank"
                            >
                                <q-tooltip>Ver consolidado</q-tooltip>
                            </q-btn>
                            <q-icon 
                            flat
                            round
                            dense
                                v-else 
                                name="close" 
                                color="red" 
                                size="sm"
                            ></q-icon>
                        </q-td>
                        <q-td key="no_adeudo" :props="props" class="text-center">
                            <q-btn
                                v-if="props.row.tiene_no_adeudo"
                                flat
                                round
                                dense
                                icon="library_books"
                                color="green"
                                size="sm"
                                :href="'/constancias/verificar/' + props.row.no_adeudo_biblioteca_uuid"
                                target="_blank"
                            >
                                <q-tooltip>Ver constancia de no adeudo</q-tooltip>
                            </q-btn>
                            <q-icon 
                            flat
                            round
                            dense
                                v-else 
                                name="close" 
                                color="red" 
                                size="sm"
                            ></q-icon>
                        </q-td>
                        <q-td key="estado_listo" :props="props" class="text-center">
                            <q-badge v-if="props.row.esta_listo" color="green">
                                <q-icon name="check_circle" size="xs" class="q-mr-xs"></q-icon>
                                Listo
                            </q-badge>
                            <q-badge v-else color="orange">
                                <q-icon name="pending" size="xs" class="q-mr-xs"></q-icon>
                                Incompleto
                            </q-badge>
                        </q-td>
                        <q-td key="acciones" :props="props">
                            <div class="row q-gutter-xs items-center no-wrap justify-center">
                                <q-btn
                                    v-if="props.row.tiene_certificado"
                                    flat
                                    round
                                    dense
                                    icon="picture_as_pdf"
                                    color="green"
                                    size="sm"
                                    @click="verCertificado(props.row)"
                                >
                                    <q-tooltip>Ver certificado</q-tooltip>
                                </q-btn>

                                <q-btn
                                    v-if="props.row.esta_listo && !props.row.tiene_certificado"
                                    color="primary"
                                    flat
                                    icon="verified"
                                    label="Iniciar emisión"
                                    @click="iniciarEmision(props.row)"
                                    :loading="props.row.procesando"
                                ></q-btn>

                                <q-btn
                                    v-if="props.row.esta_listo && props.row.tiene_certificado"
                                    color="orange"
                                    flat
                                    round
                                    dense
                                    size="sm"
                                    icon="refresh"
                                    @click="reiniciarEmision(props.row)"
                                    :loading="props.row.procesando"
                                >
                                    <q-tooltip>Elimina firmas previas y regenera con la plantilla digital</q-tooltip>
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
        <q-card style="min-width: 700px">
            <q-card-section class="bg-primary text-white">
                <div class="text-h6">Detalle del trámite</div>
            </q-card-section>

            <q-card-section v-if="tramiteSeleccionado">
                <q-list bordered separator>
                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Alumno</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.nombre_completo }}</q-item-label>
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
                            <q-item-label caption>Escuela</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.escuela }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Currícula</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.curricula }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Tipo de certificado</q-item-label>
                            <q-item-label>
                                <q-badge :color="tramiteSeleccionado.tipo === 'TOTAL' ? 'blue' : 'purple'">
                                    @{{ tramiteSeleccionado.tipo }}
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
                            <q-item-label caption>Semestre</q-item-label>
                            <q-item-label>@{{ tramiteSeleccionado.semestre }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-separator></q-separator>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Requisitos</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_foto ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_foto ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Foto cargada</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_consolidado ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_consolidado ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Consolidado de notas emitido</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_no_adeudo ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_no_adeudo ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Constancia de no adeudo emitida</q-item-label>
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

    {{-- Dialog para ver certificado PDF --}}
    <q-dialog v-model="dialogCertificado" maximized>
        <q-card class="column full-height">
            <q-card-section class="bg-primary text-white row items-center q-pb-sm">
                <div class="text-h6">
                    Certificado
                    <span v-if="tramiteCertificado"> — @{{ tramiteCertificado.nombre_completo }} (@{{ tramiteCertificado.alumno_id }})</span>
                </div>
                <q-space></q-space>
                <q-btn
                    v-if="tramiteCertificado"
                    flat
                    dense
                    icon="download"
                    label="Descargar"
                    color="white"
                    class="q-mr-sm"
                    :href="urlDescargaCertificado"
                    target="_blank"
                ></q-btn>
                <q-btn flat dense round icon="close" color="white" v-close-popup></q-btn>
            </q-card-section>

            <q-card-section class="col q-pa-none" style="min-height: 0;">
                <iframe
                    v-if="urlVistaCertificado"
                    :src="urlVistaCertificado"
                    style="width: 100%; height: calc(100vh - 70px); border: 0;"
                    title="Vista previa del certificado"
                ></iframe>
            </q-card-section>
        </q-card>
    </q-dialog>
@endsection

@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                escuela_id: null,
                semestre: '{{ $semestre }}',
                escuelas: {!! json_encode($escuelas) !!},
                semestres: {!! json_encode($semestres) !!},
                tramites: [],
                cargando: false,
                filtro: '',
                soloListos: false,
                total: 0,
                listos: 0,
                incompletos: 0,
                columnas: [
                    { name: 'alumno_id', label: 'Código', field: 'alumno_id', align: 'left', sortable: true },
                    { name: 'nombre_completo', label: 'Alumno', field: 'nombre_completo', align: 'left', sortable: true },
                    { name: 'escuela', label: 'Escuela', field: 'escuela', align: 'left', sortable: true },
                    { name: 'curricula', label: 'Currícula', field: 'curricula', align: 'left', sortable: true },
                    { name: 'tipo', label: 'Tipo', field: 'tipo', align: 'center', sortable: true },
                    { name: 'fecha_solicitud', label: 'Fecha', field: 'fecha_solicitud', align: 'center', sortable: true },
                    { name: 'foto', label: 'Foto', align: 'center' },
                    { name: 'consolidado', label: 'Consolidado', align: 'center' },
                    { name: 'no_adeudo', label: 'No Adeudo', align: 'center' },
                    { name: 'estado_listo', label: 'Estado', align: 'center', sortable: true },
                    { name: 'acciones', label: 'Acciones', align: 'center' }
                ],
                pagination: {
                    rowsPerPage: 15
                },
                dialogDetalle: false,
                tramiteSeleccionado: null,
                dialogCertificado: false,
                tramiteCertificado: null
            },
            computed: {
                tramitesFiltrados: function() {
                    var self = this;
                    var filtrados = this.tramites;
                    
                    if (this.soloListos) {
                        filtrados = filtrados.filter(function(t) {
                            return t.esta_listo;
                        });
                    }
                    
                    return filtrados;
                },
                urlVistaCertificado: function() {
                    if (!this.tramiteCertificado) {
                        return '';
                    }
                    return '/certificaciones/admin/listos-certificado/'
                        + this.tramiteCertificado.tramite_id
                        + '/descargar-certificado?inline=1';
                },
                urlDescargaCertificado: function() {
                    if (!this.tramiteCertificado) {
                        return '';
                    }
                    return '/certificaciones/admin/listos-certificado/'
                        + this.tramiteCertificado.tramite_id
                        + '/descargar-certificado';
                }
            },
            mounted: function() {
                this.cargarTramites();
            },
            methods: {
                verCertificado: function(tramite) {
                    this.tramiteCertificado = tramite;
                    this.dialogCertificado = true;
                },
                cargarTramites: function() {
                    this.cargando = true;
                    
                    var url = '/certificaciones/admin/listos-certificado/tramites';
                    var params = {
                        semestre: this.semestre
                    };
                    
                    if (this.escuela_id) {
                        params.escuela_id = this.escuela_id;
                    }
                    
                    this.$http.get(url, { params: params }).then(function(res) {
                        this.cargando = false;
                        if (res.data.success) {
                            this.tramites = res.data.tramites.map(function(t) {
                                t.procesando = false;
                                return t;
                            });
                            this.total = res.data.total;
                            this.listos = res.data.listos;
                            this.incompletos = res.data.incompletos;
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
                iniciarEmision: function(tramite) {
                    var self = this;
                    var nombreAlumno = tramite.nombre_completo || tramite.alumno_id || '';
                    
                    this.$q.dialog({
                        title: 'Iniciar emisión de certificado',
                        message: '¿Está seguro de iniciar la emisión del certificado para ' + nombreAlumno + '?',
                        cancel: {
                            label: 'Cancelar',
                            flat: true
                        },
                        ok: {
                            label: 'Iniciar',
                            color: 'primary'
                        }
                    }).onOk(function() {
                        tramite.procesando = true;
                        
                        var url = '/certificaciones/admin/listos-certificado/' + tramite.tramite_id + '/iniciar-emision';
                        
                        self.$http.post(url).then(function(res) {
                            tramite.procesando = false;
                            if (res.data.success) {
                                self.$q.notify({
                                    type: 'positive',
                                    message: 'Certificado generado exitosamente',
                                    position: 'top',
                                    timeout: 3000
                                });
                                // Recargar los trámites
                                self.cargarTramites();
                            } else {
                                var mensaje = res.data.message || 'Error al generar el certificado';
                                if (res.data.errores && res.data.errores.length > 0) {
                                    mensaje += ': ' + res.data.errores.join(', ');
                                }
                                self.$q.notify({
                                    type: 'negative',
                                    message: mensaje,
                                    position: 'top',
                                    timeout: 5000
                                });
                            }
                        }).catch(function(err) {
                            tramite.procesando = false;
                            var mensaje = 'Error al generar el certificado';
                            if (err.response && err.response.data) {
                                if (err.response.data.message) {
                                    mensaje = err.response.data.message;
                                }
                                if (err.response.data.errores && err.response.data.errores.length > 0) {
                                    mensaje += ': ' + err.response.data.errores.join(', ');
                                }
                            }
                            self.$q.notify({
                                type: 'negative',
                                message: mensaje,
                                position: 'top',
                                timeout: 5000
                            });
                        });
                    });
                },
                reiniciarEmision: function(tramite) {
                    var self = this;
                    var nombreAlumno = tramite.nombre_completo || tramite.alumno_id || '';
                    var etapas = (tramite.etapas_certificado || []).join(', ');

                    this.$q.dialog({
                        title: 'Reiniciar emisión',
                        message: 'Se eliminarán todas las versiones/firmas del certificado de ' + nombreAlumno
                            + (etapas ? ' (etapas actuales: ' + etapas + ')' : '')
                            + ' y se generará uno nuevo con la plantilla digital. ¿Continuar?',
                        cancel: {
                            label: 'Cancelar',
                            flat: true
                        },
                        ok: {
                            label: 'Reiniciar',
                            color: 'orange'
                        }
                    }).onOk(function() {
                        tramite.procesando = true;

                        var url = '/certificaciones/admin/listos-certificado/' + tramite.tramite_id + '/reiniciar-emision';

                        self.$http.post(url).then(function(res) {
                            tramite.procesando = false;
                            if (res.data.success) {
                                self.$q.notify({
                                    type: 'positive',
                                    message: res.data.message || 'Certificado regenerado exitosamente',
                                    position: 'top',
                                    timeout: 4000
                                });
                                self.cargarTramites();
                            } else {
                                var mensaje = res.data.message || 'Error al reiniciar la emisión';
                                if (res.data.errores && res.data.errores.length > 0) {
                                    mensaje += ': ' + res.data.errores.join(', ');
                                }
                                self.$q.notify({
                                    type: 'negative',
                                    message: mensaje,
                                    position: 'top',
                                    timeout: 5000
                                });
                            }
                        }).catch(function(err) {
                            tramite.procesando = false;
                            var mensaje = 'Error al reiniciar la emisión';
                            if (err.response && err.response.data) {
                                if (err.response.data.message) {
                                    mensaje = err.response.data.message;
                                }
                                if (err.response.data.errores && err.response.data.errores.length > 0) {
                                    mensaje += ': ' + err.response.data.errores.join(', ');
                                }
                            }
                            self.$q.notify({
                                type: 'negative',
                                message: mensaje,
                                position: 'top',
                                timeout: 5000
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
