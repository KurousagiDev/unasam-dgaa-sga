@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Solicitud de Certificado de Estudios
        </q-toolbar-title>
    </div>
    <q-space></q-space>
@endsection
@section('content')
    {{-- Datos del alumno --}}
    <q-card class="q-mb-md" flat square>
        <q-card-section>
            <div class="row q-col-gutter-md items-center">
                <div class="col-auto">
                    <q-avatar size="64px" color="primary" text-color="white">
                        <img src="/res/fotos/{{ $alumno->getId() }}.jpg" 
                             alt="Foto" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div style="display:none;">{{ strtoupper(substr($alumno->NombreCompleto, 0, 2)) }}</div>
                    </q-avatar>
                </div>
                <div class="col">
                    <div class="text-h6 q-mb-xs">{{ $alumno->NombreCompleto }}</div>
                    <div class="text-caption text-grey">
                        <strong>Código:</strong> {{ $alumno->alumno }} 
                        | <strong>Escuela:</strong> {{ $alumno->escuela->nombre ?? 'N/A' }}
                        | <strong>Currícula:</strong> {{ $alumno->Curricula }}
                    </div>
                </div>
            </div>
        </q-card-section>
    </q-card>

    <div class="row q-col-gutter-md">
        {{-- Columna izquierda: Formulario --}}
        <div class="col-12 col-lg-4">
            <q-card flat bordered>
                <q-card-section>
                    <div class="text-h6">Registrar trámite</div>
                    <p class="text-caption text-grey">Complete los datos para iniciar su solicitud de certificado.</p>
                </q-card-section>
                <q-separator></q-separator>
                <q-card-section>
                    <form id="form-solicitud" @submit.prevent="enviarSolicitud">
                        <div class="row q-col-gutter-md">
                            {{-- Tipo de certificado --}}
                            <div class="col-12">
                                <div class="text-subtitle2 q-mb-sm">Tipo de certificado</div>
                                <q-btn-toggle
                                    spread
                                    v-model="form.tipo_certificado"
                                    toggle-color="primary"
                                    :options="opcionesTipo"
                                    @input="onTipoChange"
                                ></q-btn-toggle>
                                
                                {{-- Descripción del tipo seleccionado --}}
                                <q-banner v-if="form.tipo_certificado === 'completo'" class="bg-blue-1 text-primary q-mt-md" dense rounded>
                                    <template v-slot:avatar>
                                        <q-icon name="info" color="primary"></q-icon>
                                    </template>
                                    <div class="text-weight-medium">Certificado Completo</div>
                                    <div class="text-caption">
                                        Incluye todos los cursos aprobados de su historial académico, organizados por ciclos. 
                                        Este certificado muestra su trayectoria completa en la universidad.
                                    </div>
                                </q-banner>
                                
                                <q-banner v-else class="bg-orange-1 text-orange-9 q-mt-md" dense rounded>
                                    <template v-slot:avatar>
                                        <q-icon name="info" color="orange"></q-icon>
                                    </template>
                                    <div class="text-weight-medium">Certificado Parcial</div>
                                    <div class="text-caption">
                                        Seleccione únicamente los cursos que desea incluir en el certificado. 
                                        Puede elegir ciclos completos o cursos específicos según sus necesidades.
                                    </div>
                                </q-banner>
                            </div>

                            {{-- Foto obligatoria --}}
                            <div class="col-12">
                                <div class="text-subtitle2 q-mb-sm">Foto (obligatoria)</div>
                                <div class="row q-col-gutter-sm items-center">
                                    <div class="col-12 text-center">
                                        <q-avatar size="120px" v-if="previewFoto">
                                            <img :src="previewFoto" alt="Vista previa">
                                        </q-avatar>
                                        <q-avatar size="120px" color="grey-4" icon="photo_camera" v-else></q-avatar>
                                    </div>
                                    <div class="col-12">
                                        <q-file
                                                v-model="form.foto"
                                                accept="image/*"
                                                label="Seleccionar foto"
                                                square
                                                outlined
                                                dense
                                                @input="onFotoSelect"
                                                clearable>
                                            <template v-slot:prepend>
                                                <q-icon name="attach_file"></q-icon>
                                            </template>
                                        </q-file>
                                        <p class="text-caption text-grey q-mt-xs">Fondo blanco, tamaño carnet. También puede entregar físicamente en OGE.</p>
                                        <p v-if="errores.foto" class="text-caption text-negative q-mt-xs">Debe cargar una foto de tamaño carnet.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <q-banner v-if="tramiteRegistrado" class="bg-green-1 text-green-9 q-mb-md" dense rounded>
                                    <template v-slot:avatar>
                                        <q-icon name="check_circle" color="green"></q-icon>
                                    </template>
                                    <div class="text-weight-medium">Solicitud registrada</div>
                                    <div class="text-caption">
                                        Trámite #@{{ tramiteRegistrado.id }} - @{{ tramiteRegistrado.tipo }} - @{{ tramiteRegistrado.estado }}
                                    </div>
                                </q-banner>

                                <q-btn
                                    type="submit"
                                    label="Enviar solicitud"
                                    icon="send"
                                    color="primary"
                                    :loading="enviando"
                                    :disable="tramiteRegistrado !== null"
                                    unelevated
                                    class="full-width"
                                ></q-btn>
                                
                                <p v-if="tramiteRegistrado" class="text-caption text-grey text-center q-mt-sm">
                                    Ya tiene una solicitud registrada para este semestre.
                                </p>
                            </div>
                        </div>
                    </form>
                </q-card-section>
            </q-card>
        </div>

        {{-- Columna derecha: Tabla de cursos --}}
        <div class="col-12 col-lg-8">
            <q-card flat bordered>
                <q-card-section>
                    <div class="row items-center">
                        <div class="col">
                            <div class="text-h6">Historial de cursos</div>
                            <p class="text-caption text-grey" v-if="form.tipo_certificado === 'parcial'">
                                Seleccione los cursos a incluir en el certificado parcial.
                            </p>
                            <p class="text-caption text-grey" v-else>
                                Cursos del alumno organizados por ciclo.
                            </p>
                        </div>
                        <div class="col-auto" v-if="form.tipo_certificado === 'parcial'">
                            <q-toggle
                                v-model="seleccionDetallada"
                                label="Selección detallada"
                                left-label
                                dense
                            />
                        </div>
                    </div>
                </q-card-section>
                
                @foreach($ciclos as $index => $ciclo)
                    <q-expansion-item
                        v-model="ciclosExpandidos[{{ $index }}]"
                        expand-separator
                        header-class="bg-grey-3"
                    >
                        <template v-slot:header>
                            <q-item-section avatar v-if="form.tipo_certificado === 'parcial'" @click.stop>
                                <q-checkbox 
                                    :value="todosCicloSeleccionados({{ json_encode($ciclo->cursos->where('aprobado', true)->pluck('id')->values()->all()) }})"
                                    @input="toggleCiclo({{ json_encode($ciclo->cursos->where('aprobado', true)->pluck('id')->values()->all()) }})"
                                    dense
                                />
                            </q-item-section>
                            <q-item-section>
                                <q-item-label class="text-weight-bold">
                                    {{ $ciclo->datos->romano }} ciclo ({{ $ciclo->cursos->count() }} cursos)
                                </q-item-label>
                                <q-item-label caption>
                                    {{ $ciclo->cursos->where('aprobado', true)->sum('numero_creditos') }} / {{ $ciclo->cursos->sum('numero_creditos') }} créditos aprobados
                                    | Promedio: {{ sprintf('%.2f', $ciclo->cursos->where('aprobado', true)->sum('promedio_por_creditos') / ($ciclo->cursos->where('aprobado', true)->sum('numero_creditos') ?: 1)) }}
                                </q-item-label>
                            </q-item-section>
                        </template>
                        
                        <div class="q-markup-table q-table--flat q-table--bordered q-table__container q-table--dense q-table--vertical-separator">
                            <div class="q-table__middle">
                                <table class="q-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center" v-if="form.tipo_certificado === 'parcial'">Sel.</th>
                                            <th class="text-center">Código</th>
                                            <th class="text-left">Nombre de la asignatura</th>
                                            <th class="text-center">Tipo</th>
                                            <th class="text-center">Con</th>
                                            <th class="text-center">Cré.</th>
                                            <th class="text-center">Sem</th>
                                            <th class="text-center">Prom</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ciclo->cursos as $curso)
                                            <tr>
                                                <td class="text-center" v-if="form.tipo_certificado === 'parcial'">
                                                    @if($curso->aprobado)
                                                        <q-checkbox 
                                                            v-model="form.cursos" 
                                                            :val="{{ $curso->id }}"
                                                            :disable="!seleccionDetallada"
                                                            dense
                                                        />
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $curso->codigo }}</td>
                                                <td class="text-left">{{ $curso->nombre }}</td>
                                                <td class="text-center">{{ $curso->tipo }}</td>
                                                <td class="text-center">
                                                    @if($curso->promedio)
                                                        A
                                                    @elseif($curso->llevable)
                                                        [P]
                                                    @endif
                                                </td>
                                                <td class="text-right">{{ $curso->numero_creditos }}</td>
                                                <td class="text-center">{{ $curso->semestre }}</td>
                                                <td class="text-right">{{ $curso->promedio }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </q-expansion-item>
                @endforeach
            </q-card>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                alumnoId: '{{ $alumno->getId() }}',
                storeUrl: '{{ route('certificados.certificaciones.alumno.solicitudes.store', [$alumno]) }}',
                form: {
                    tipo_certificado: 'completo',
                    cursos: [],
                    foto: null
                },
                opcionesTipo: [{
                        label: 'Completo',
                        value: 'completo'
                    },
                    {
                        label: 'Parcial (selección de cursos)',
                        value: 'parcial'
                    }
                ],
                previewFoto: null,
                enviando: false,
                errores: {
                    foto: false
                },
                ciclosExpandidos: {{ json_encode(array_fill(0, $ciclos->count(), false)) }},
                seleccionDetallada: false,
                tramiteRegistrado: null
            },
            methods: {
                onTipoChange: function(valor) {
                    if (valor !== 'parcial') {
                        this.form.cursos = [];
                    }
                },
                todosCicloSeleccionados: function(cursosCiclo) {
                    if (cursosCiclo.length === 0) return false;
                    return cursosCiclo.every(function(id) {
                        return this.form.cursos.indexOf(id) !== -1;
                    }.bind(this));
                },
                toggleCiclo: function(cursosCiclo) {
                    var todosSeleccionados = this.todosCicloSeleccionados(cursosCiclo);
                    if (todosSeleccionados) {
                        // Deseleccionar todos los cursos del ciclo
                        cursosCiclo.forEach(function(id) {
                            var index = this.form.cursos.indexOf(id);
                            if (index !== -1) {
                                this.form.cursos.splice(index, 1);
                            }
                        }.bind(this));
                    } else {
                        // Seleccionar todos los cursos del ciclo
                        cursosCiclo.forEach(function(id) {
                            if (this.form.cursos.indexOf(id) === -1) {
                                this.form.cursos.push(id);
                            }
                        }.bind(this));
                    }
                },
                onFotoSelect: function(file) {
                    this.errores.foto = false;
                    if (!file) {
                        this.previewFoto = null;
                        return;
                    }
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        this.previewFoto = e.target.result;
                    }.bind(this);
                    reader.readAsDataURL(file);
                },
                enviarSolicitud: function() {
                    // Validaciones
                    if (!this.form.foto) {
                        this.errores.foto = true;
                        this.$q.notify({
                            type: 'negative',
                            message: 'Debe cargar una foto.',
                            position: 'top'
                        });
                        return;
                    }

                    if (this.form.tipo_certificado === 'parcial' && this.form.cursos.length === 0) {
                        this.$q.notify({
                            type: 'warning',
                            message: 'Debe seleccionar al menos un curso para el certificado parcial.',
                            position: 'top'
                        });
                        return;
                    }

                    this.errores.foto = false;
                    this.enviando = true;

                    var formData = new FormData();
                    formData.append('_token', document.head.querySelector('meta[name="csrf-token"]').content);
                    formData.append('tipo_certificado', this.form.tipo_certificado);
                    
                    if (this.form.tipo_certificado === 'parcial' && this.form.cursos.length) {
                        this.form.cursos.forEach(function(id) {
                            formData.append('cursos[]', id);
                        });
                    }
                    
                    formData.append('foto', this.form.foto);

                    this.$http.post(this.storeUrl, formData).then(function(res) {
                        this.enviando = false;
                        
                        if (res.data.success) {
                            // Guardar información del trámite registrado
                            this.tramiteRegistrado = res.data.tramite;
                            
                            // Limpiar formulario
                            this.form.foto = null;
                            this.previewFoto = null;
                            this.form.cursos = [];
                            
                            // Notificación de éxito
                            this.$q.notify({
                                type: 'positive',
                                message: res.data.message || 'Solicitud registrada correctamente.',
                                position: 'top',
                                timeout: 3000
                            });

                            // Mostrar diálogo de confirmación
                            this.$q.dialog({
                                title: 'Solicitud registrada',
                                message: 'Su solicitud de certificado ha sido registrada correctamente. ' +
                                         'Puede hacer seguimiento del estado en la sección de trámites.',
                                ok: {
                                    label: 'Entendido',
                                    color: 'primary'
                                }
                            });
                        } else {
                            this.$q.notify({
                                type: 'negative',
                                message: res.data.message || 'Error al registrar la solicitud.',
                                position: 'top'
                            });
                        }
                    }).catch(function(err) {
                        this.enviando = false;
                        
                        console.log(err);
                        var msg = 'Error al enviar la solicitud.';
                        if (err && err.data) {
                            msg = err.data.message || msg;
                            
                            // Si hay un trámite existente, mostrar información
                            if (err.data.tramite_existente) {
                                var tramite = err.data.tramite_existente;
                                this.$q.dialog({
                                    title: 'Solicitud en curso',
                                    message: 'Ya tiene una solicitud de certificado ' + tramite.tipo + 
                                             ' en estado ' + tramite.estado + ' para este semestre.',
                                    ok: {
                                        label: 'Entendido',
                                        color: 'primary'
                                    }
                                });
                                return;
                            }
                        }
                        
                        this.$q.notify({
                            type: 'negative',
                            message: msg,
                            position: 'top'
                        });
                    });
                }
            }
        });
    </script>
@endsection
