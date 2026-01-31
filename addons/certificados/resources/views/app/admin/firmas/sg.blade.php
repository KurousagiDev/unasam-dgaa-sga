@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Bandeja de Firmas - Secretaría General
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
                    <div class="text-caption text-grey">Certificados pendientes de firma</div>
                </q-card-section>
            </q-card>
        </div>
    </div>

    {{-- Tabla de trámites --}}
    <q-card flat bordered>
        <q-card-section class="bg-grey-2">
            <div class="text-h6">
                <q-icon name="description" size="sm" class="q-mr-sm"></q-icon>
                Certificados pendientes de firma por Secretaría General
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
                        <q-td key="certificado_fecha" :props="props">
                            @{{ props.row.certificado_fecha ? formatFecha(props.row.certificado_fecha) : 'N/A' }}
                        </q-td>
                        <q-td key="acciones" :props="props">
                            <div class="row q-gutter-xs items-center no-wrap justify-center">
                                <q-btn
                                    v-if="props.row.tiene_certificado"
                                    color="primary"
                                    flat
                                    icon="download"
                                    label="Descargar"
                                    @click="descargarCertificado(props.row)"
                                    :loading="props.row.descargando"
                                ></q-btn>

                                <q-btn
                                    v-if="props.row.tiene_certificado"
                                    color="green"
                                    flat
                                    icon="cloud_upload"
                                    label="Subir firmado"
                                    @click="abrirDialogSubir(props.row)"
                                    :loading="props.row.subiendo"
                                ></q-btn>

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

                    <q-item v-if="tramiteSeleccionado.certificado_fecha">
                        <q-item-section>
                            <q-item-label caption>Fecha de generación del certificado</q-item-label>
                            <q-item-label>@{{ formatFecha(tramiteSeleccionado.certificado_fecha) }}</q-item-label>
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

    {{-- Dialog para subir certificado firmado --}}
    <q-dialog v-model="dialogSubir">
        <q-card style="min-width: 500px">
            <q-card-section class="bg-primary text-white">
                <div class="text-h6">Subir certificado firmado</div>
            </q-card-section>

            <q-card-section v-if="tramiteParaSubir">
                <div class="q-mb-md">
                    <p><strong>Alumno:</strong> @{{ tramiteParaSubir.nombre_completo }}</p>
                    <p><strong>Código:</strong> @{{ tramiteParaSubir.alumno_id }}</p>
                </div>

                <q-file
                    v-model="archivoCertificado"
                    label="Seleccionar certificado firmado (PDF)"
                    accept=".pdf,application/pdf"
                    outlined
                    dense
                    :max-file-size="10485760"
                    @rejected="onRejected"
                >
                    <template v-slot:prepend>
                        <q-icon name="attach_file"></q-icon>
                    </template>
                </q-file>

                <div class="q-mt-md text-caption text-grey">
                    <q-icon name="info" size="xs"></q-icon>
                    El archivo debe ser un PDF con el certificado firmado por Secretaría General.
                </div>
            </q-card-section>

            <q-separator></q-separator>
            <q-card-actions align="right">
                <q-btn flat label="Cancelar" color="grey" @click="cerrarDialogSubir"></q-btn>
                <q-btn 
                    flat 
                    label="Subir" 
                    color="primary" 
                    @click="subirCertificado"
                    :loading="subiendo"
                    :disable="!archivoCertificado"
                ></q-btn>
            </q-card-actions>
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
                    { name: 'fecha_solicitud', label: 'Fecha solicitud', field: 'fecha_solicitud', align: 'center', sortable: true },
                    { name: 'certificado_fecha', label: 'Fecha certificado', field: 'certificado_fecha', align: 'center', sortable: true },
                    { name: 'acciones', label: 'Acciones', align: 'center' }
                ],
                pagination: {
                    rowsPerPage: 15
                },
                dialogDetalle: false,
                tramiteSeleccionado: null,
                dialogSubir: false,
                tramiteParaSubir: null,
                archivoCertificado: null,
                subiendo: false
            },
            mounted: function() {
                this.cargarTramites();
            },
            methods: {
                cargarTramites: function() {
                    this.cargando = true;
                    
                    var url = '/certificaciones/admin/firmas/sg/tramites';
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
                                t.descargando = false;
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
                descargarCertificado: function(tramite) {
                    if (!tramite.tiene_certificado) {
                        this.$q.notify({
                            type: 'warning',
                            message: 'No hay certificado disponible para descargar.',
                            position: 'top'
                        });
                        return;
                    }

                    var url = '/certificaciones/admin/firmas/sg/' + tramite.tramite_id + '/descargar';
                    window.open(url, '_blank');
                },
                verDetalle: function(tramite) {
                    this.tramiteSeleccionado = tramite;
                    this.dialogDetalle = true;
                },
                formatFecha: function(fecha) {
                    if (!fecha) return 'N/A';
                    var date = new Date(fecha);
                    return date.toLocaleDateString('es-PE', {
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                abrirDialogSubir: function(tramite) {
                    this.tramiteParaSubir = tramite;
                    this.archivoCertificado = null;
                    this.dialogSubir = true;
                },
                cerrarDialogSubir: function() {
                    this.dialogSubir = false;
                    this.tramiteParaSubir = null;
                    this.archivoCertificado = null;
                },
                subirCertificado: function() {
                    if (!this.archivoCertificado || !this.tramiteParaSubir) {
                        this.$q.notify({
                            type: 'warning',
                            message: 'Debe seleccionar un archivo PDF.',
                            position: 'top'
                        });
                        return;
                    }

                    this.subiendo = true;
                    this.tramiteParaSubir.subiendo = true;

                    var formData = new FormData();
                    formData.append('certificado_firmado', this.archivoCertificado);

                    var url = '/certificaciones/admin/firmas/sg/' + this.tramiteParaSubir.tramite_id + '/subir-firmado';

                    this.$http.post(url, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then(function(res) {
                        this.subiendo = false;
                        this.tramiteParaSubir.subiendo = false;
                        
                        if (res.data.success) {
                            this.$q.notify({
                                type: 'positive',
                                message: 'Certificado firmado subido exitosamente',
                                position: 'top',
                                timeout: 3000
                            });
                            this.cerrarDialogSubir();
                            this.cargarTramites();
                        } else {
                            this.$q.notify({
                                type: 'negative',
                                message: res.data.message || 'Error al subir el certificado',
                                position: 'top',
                                timeout: 5000
                            });
                        }
                    }.bind(this)).catch(function(err) {
                        this.subiendo = false;
                        this.tramiteParaSubir.subiendo = false;
                        
                        var mensaje = 'Error al subir el certificado';
                        if (err.response && err.response.data && err.response.data.message) {
                            mensaje = err.response.data.message;
                        }
                        
                        this.$q.notify({
                            type: 'negative',
                            message: mensaje,
                            position: 'top',
                            timeout: 5000
                        });
                    }.bind(this));
                },
                onRejected: function(rejectedEntries) {
                    this.$q.notify({
                        type: 'negative',
                        message: 'El archivo debe ser un PDF y no exceder 10MB.',
                        position: 'top'
                    });
                }
            }
        });
    </script>
@endsection
