@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Bandeja - Trámites Completos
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
        <div class="col-12 col-lg-4">
            <q-card flat bordered>
                <q-card-section class="text-center">
                    <div class="text-h4 text-primary">@{{ total }}</div>
                    <div class="text-caption text-grey">Trámites completos</div>
                </q-card-section>
            </q-card>
        </div>
    </div>

    {{-- Tabla de trámites --}}
    <q-card flat bordered>
        <q-card-section class="bg-grey-2">
            <div class="text-h6">
                <q-icon name="verified" size="sm" class="q-mr-sm"></q-icon>
                Trámites con todos los requisitos y firmas completas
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
                    <q-tr :props="props" class="bg-green-1">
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
                        <q-td key="firmas" :props="props" class="text-center">
                            <div class="row q-gutter-xs justify-center">
                                <q-icon 
                                    v-if="props.row.tiene_firma_drca" 
                                    name="check" 
                                    color="green" 
                                    size="sm"
                                ></q-icon>
                                <q-icon 
                                    v-else 
                                    name="close" 
                                    color="red" 
                                    size="sm"
                                ></q-icon>
                                <q-icon 
                                    v-if="props.row.tiene_firma_oga" 
                                    name="check" 
                                    color="green" 
                                    size="sm"
                                ></q-icon>
                                <q-icon 
                                    v-else 
                                    name="close" 
                                    color="red" 
                                    size="sm"
                                ></q-icon>
                                <q-icon 
                                    v-if="props.row.tiene_firma_sg" 
                                    name="check" 
                                    color="green" 
                                    size="sm"
                                ></q-icon>
                                <q-icon 
                                    v-else 
                                    name="close" 
                                    color="red" 
                                    size="sm"
                                ></q-icon>
                            </div>
                        </q-td>
                        <q-td key="estado" :props="props" class="text-center">
                            <q-badge :color="props.row.estado === 'EMITIDO' ? 'green' : 'blue'">
                                @{{ props.row.estado }}
                            </q-badge>
                        </q-td>
                        <q-td key="acciones" :props="props">
                            <div class="row q-gutter-xs items-center no-wrap justify-center">
                                <q-btn
                                    v-if="props.row.certificado_final_url"
                                    flat
                                    round
                                    dense
                                    icon="picture_as_pdf"
                                    color="blue"
                                    size="sm"
                                    @click="verCertificado(props.row)"
                                >
                                    <q-tooltip>Ver certificado final</q-tooltip>
                                </q-btn>

                                <q-btn
                                    v-if="props.row.estado !== 'EMITIDO'"
                                    color="green"
                                    flat
                                    dense
                                    round
                                    size="sm"
                                    icon="check_circle"
                                    @click="marcarEmitido(props.row)"
                                    :loading="props.row.procesando"
                                >
                                    <q-tooltip>Marcar como emitido</q-tooltip>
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

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Estado</q-item-label>
                            <q-item-label>
                                <q-badge :color="tramiteSeleccionado.estado === 'EMITIDO' ? 'green' : 'blue'">
                                    @{{ tramiteSeleccionado.estado }}
                                </q-badge>
                            </q-item-label>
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

                    <q-separator></q-separator>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Firmas</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_firma_drca ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_firma_drca ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Firma DRCA</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_firma_oga ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_firma_oga ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Firma OGA</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon 
                                :name="tramiteSeleccionado.tiene_firma_sg ? 'check_circle' : 'cancel'" 
                                :color="tramiteSeleccionado.tiene_firma_sg ? 'green' : 'red'"
                            ></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Firma Secretaría General</q-item-label>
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
                    Certificado final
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
                total: 0,
                columnas: [
                    { name: 'alumno_id', label: 'Código', field: 'alumno_id', align: 'left', sortable: true },
                    { name: 'nombre_completo', label: 'Alumno', field: 'nombre_completo', align: 'left', sortable: true },
                    { name: 'escuela', label: 'Escuela', field: 'escuela', align: 'left', sortable: true },
                    { name: 'curricula', label: 'Currícula', field: 'curricula', align: 'left', sortable: true },
                    { name: 'tipo', label: 'Tipo', field: 'tipo', align: 'center', sortable: true },
                    { name: 'fecha_solicitud', label: 'Fecha', field: 'fecha_solicitud', align: 'center', sortable: true },
                    { name: 'firmas', label: 'Firmas (DRCA/OGA/SG)', align: 'center' },
                    { name: 'estado', label: 'Estado', align: 'center', sortable: true },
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
                urlVistaCertificado: function() {
                    if (!this.tramiteCertificado) {
                        return '';
                    }
                    return '/certificaciones/admin/completos/'
                        + this.tramiteCertificado.tramite_id
                        + '/descargar-certificado?inline=1';
                },
                urlDescargaCertificado: function() {
                    if (!this.tramiteCertificado) {
                        return '';
                    }
                    return '/certificaciones/admin/completos/'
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
                    
                    var url = '/certificaciones/admin/completos/tramites';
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
                marcarEmitido: function(tramite) {
                    var self = this;
                    var nombreAlumno = tramite.nombre_completo || tramite.alumno_id || '';
                    
                    this.$q.dialog({
                        title: 'Marcar trámite como emitido',
                        message: '¿Está seguro de marcar el trámite de ' + nombreAlumno + ' como emitido? El alumno podrá descargar el certificado final.',
                        cancel: {
                            label: 'Cancelar',
                            flat: true
                        },
                        ok: {
                            label: 'Marcar como emitido',
                            color: 'green'
                        }
                    }).onOk(function() {
                        tramite.procesando = true;
                        
                        var url = '/certificaciones/admin/completos/' + tramite.tramite_id + '/marcar-emitido';
                        
                        self.$http.post(url).then(function(res) {
                            tramite.procesando = false;
                            if (res.data.success) {
                                self.$q.notify({
                                    type: 'positive',
                                    message: 'Trámite marcado como emitido exitosamente',
                                    position: 'top',
                                    timeout: 3000
                                });
                                self.cargarTramites();
                            } else {
                                self.$q.notify({
                                    type: 'negative',
                                    message: res.data.message || 'Error al marcar el trámite como emitido',
                                    position: 'top',
                                    timeout: 5000
                                });
                            }
                        }).catch(function(err) {
                            tramite.procesando = false;
                            var mensaje = 'Error al marcar el trámite como emitido';
                            if (err.response && err.response.data && err.response.data.message) {
                                mensaje = err.response.data.message;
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
