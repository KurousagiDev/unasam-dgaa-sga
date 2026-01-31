@extends('certificados::layouts.app')
@section('title')
    <div class="col-xs-7">
        <q-toolbar-title>
            Certificado de Estudios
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

    @if($tramiteActual)
        {{-- Banner informativo según el estado --}}
        @if($tramiteActual->estado === 'REGISTRADO')
        <q-banner class="bg-blue-1 text-primary q-mb-md" dense rounded>
            <template v-slot:avatar>
                <q-icon name="info" color="primary"></q-icon>
            </template>
            <div class="text-weight-medium">Su solicitud ha sido registrada correctamente</div>
            <div class="text-caption">
                El trámite está en proceso de revisión. Se verificarán los documentos y se procederá con la generación del certificado.
                Recibirá notificaciones sobre el avance del proceso.
            </div>
        </q-banner>
        @elseif($tramiteActual->estado === 'OBSERVADO')
        <q-banner class="bg-orange-1 text-orange-9 q-mb-md" dense rounded>
            <template v-slot:avatar>
                <q-icon name="warning" color="orange"></q-icon>
            </template>
            <div class="text-weight-medium">Su solicitud tiene observaciones</div>
            <div class="text-caption">
                Por favor, revise las observaciones indicadas y tome las acciones necesarias.
                Puede comunicarse con la oficina correspondiente para más información.
            </div>
        </q-banner>
        @endif

        {{-- Hay un trámite en curso --}}
        <div class="row q-col-gutter-md">
            {{-- Columna izquierda: Información y seguimiento --}}
            <div class="col-12 col-lg-8">
                <q-card flat bordered>
                    <q-card-section class=" text-primary">
                        <div class="text-h6">
                            <q-icon name="pending_actions" size="sm" class="q-mr-sm"></q-icon>
                            Trámite en curso
                        </div>
                    </q-card-section>
                    <q-separator inset></q-separator>
                    <q-card-section class="row q-col-gutter-lg">
                         {{-- Información del trámite --}}
                         <div class="col-12 col-lg-6">
                            <q-list bordered separator>
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Número de trámite</q-item-label>
                                        <q-item-label class="text-weight-medium">#{{ $tramiteActual->id }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                                
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Tipo de certificado</q-item-label>
                                        <q-item-label>
                                            <q-badge :color="'{{ $tramiteActual->tipo === 'COMPLETO' ? 'blue' : 'purple' }}'">
                                                {{ $tramiteActual->tipo }}
                                            </q-badge>
                                        </q-item-label>
                                    </q-item-section>
                                </q-item>
                                
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Estado</q-item-label>
                                        <q-item-label>
                                            <q-badge :color="'{{ $tramiteActual->estado === 'REGISTRADO' ? 'green' : 'orange' }}'">
                                                {{ $tramiteActual->estado }}
                                            </q-badge>
                                        </q-item-label>
                                    </q-item-section>
                                </q-item>
                                
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Fecha de solicitud</q-item-label>
                                        <q-item-label>{{ $tramiteActual->fecha }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                                
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Semestre</q-item-label>
                                        <q-item-label>{{ $tramiteActual->semestre }}</q-item-label>
                                    </q-item-section>
                                </q-item>

                                @if($tramiteActual->observacion)
                                <q-item>
                                    <q-item-section>
                                        <q-item-label caption>Observación</q-item-label>
                                        <q-item-label class="text-orange-9">{{ $tramiteActual->observacion }}</q-item-label>
                                    </q-item-section>
                                </q-item>
                                @endif
                            </q-list>
                        </div>

                        {{-- Seguimiento del trámite --}}
                        <div class="col-12 col-lg-6">
                            <div class="text-subtitle1 q-mb-md">Seguimiento</div>
                            <q-timeline color="primary">
                                {{-- Registro inicial --}}
                                <q-timeline-entry
                                    title="Solicitud registrada"
                                    subtitle="{{ $tramiteActual->fecha }}"
                                    icon="check_circle"
                                    color="green"
                                >
                                    <div class="text-caption">
                                        Su solicitud ha sido registrada correctamente.
                                    </div>
                                </q-timeline-entry>

                                {{-- Firmas (versiones) --}}
                                @forelse($tramiteActual->versiones as $version)
                                <q-timeline-entry
                                    title="Firmado por {{ $version->etapa }}"
                                    subtitle="{{ $version->fecha ?? '' }}"
                                    icon="verified"
                                    color="blue"
                                >
                                    <div class="text-caption">
                                        Documento firmado y aprobado.
                                    </div>
                                </q-timeline-entry>
                                @empty
                                <q-timeline-entry
                                    title="Pendiente de revisión"
                                    icon="schedule"
                                    color="grey"
                                >
                                    <div class="text-caption">
                                        Su trámite está en proceso de revisión.
                                    </div>
                                </q-timeline-entry>
                                @endforelse
                            </q-timeline>
                        </div>

                        {{-- Cursos seleccionados (si es parcial) --}}
                        @if($tramiteActual->tipo === 'PARCIAL' && $tramiteActual->cursos->count() > 0)
                        <q-separator class="q-my-md"></q-separator>
                        <div class="text-subtitle1 q-mb-md">Cursos seleccionados</div>
                        <div class="q-gutter-sm">
                            @foreach($tramiteActual->cursos as $curso)
                            <q-chip color="primary" text-color="white" icon="school">
                                {{ $curso->codigo ?? $curso->id }} - {{ $curso->nombre ?? 'Curso' }}
                            </q-chip>
                            @endforeach
                        </div>
                        @endif
                    </q-card-section>

                    <q-separator></q-separator>
                    <q-card-actions align="right">
                        <q-btn 
                            flat 
                            color="primary" 
                            icon="refresh" 
                            label="Actualizar"
                            @click="location.reload()"
                        ></q-btn>
                    </q-card-actions>
                </q-card>
            </div>

            {{-- Columna derecha: Documentos --}}
            <div class="col-12 col-lg-4">
                <q-card flat bordered>
                    <q-card-section class="bg-grey-2">
                        <div class="text-h6">
                            <q-icon name="folder" size="sm" class="q-mr-sm"></q-icon>
                            Documentos requeridos
                        </div>
                    </q-card-section>
                    
                   
                    <q-list bordered separator clickable v-ripple>
                        {{-- Consolidado de Notas --}}
                        <q-item>
                            <q-item-section avatar>
                                <q-icon name="description" color="blue" size="md"></q-icon>
                            </q-item-section>
                            <q-item-section>
                                <q-item-label>Consolidado de Notas</q-item-label>
                                @if($tramiteActual->consolidado_url)
                                    <q-item-label caption class="text-positive">
                                        <q-icon name="check_circle" size="xs"></q-icon>
                                        Disponible
                                    </q-item-label>
                                @else
                                    <q-item-label caption>
                                        <q-badge color="grey" label="Pendiente"></q-badge>
                                    </q-item-label>
                                @endif
                            </q-item-section>
                            @if($tramiteActual->consolidado_url)
                            <q-item-section side>
                                <q-btn 
                                    flat
                                    round
                                    dense
                                    icon="download" 
                                    color="primary"
                                    href="{{ $tramiteActual->getConsolidadoVerificacionUrl() }}"
                                    target="_blank"
                                >
                                    <q-tooltip>Ver/Descargar</q-tooltip>
                                </q-btn>
                            </q-item-section>
                            @endif
                        </q-item>

                        {{-- Constancia de No Adeudo --}}
                        <q-item>
                            <q-item-section avatar>
                                <q-icon name="library_books" color="green" size="md"></q-icon>
                            </q-item-section>
                            <q-item-section>
                                <q-item-label>Constancia de No Adeudo</q-item-label>
                                @if($tramiteActual->no_adeudo_biblioteca_url)
                                    <q-item-label caption class="text-positive">
                                        <q-icon name="check_circle" size="xs"></q-icon>
                                        Disponible
                                    </q-item-label>
                                @else
                                    <q-item-label caption>
                                        <q-badge color="grey" label="Pendiente"></q-badge>
                                    </q-item-label>
                                @endif
                            </q-item-section>
                            @if($tramiteActual->no_adeudo_biblioteca_url)
                            <q-item-section side>
                                <q-btn 
                                    flat
                                    round
                                    dense
                                    icon="download" 
                                    color="primary"
                                    href="{{ $tramiteActual->getNoAdeudoBibliotecaVerificacionUrl() }}"
                                    target="_blank"
                                >
                                    <q-tooltip>Ver/Descargar</q-tooltip>
                                </q-btn>
                            </q-item-section>
                            @endif
                        </q-item>
                    </q-list>
                </q-card>
            </div>
        </div>

    @elseif($tramiteCompletado)
        {{-- Banner informativo según el estado --}}
        @if($tramiteCompletado->estado === 'EMITIDO')
        <q-banner class="bg-green-1 text-green-9 q-mb-md" dense rounded>
            <template v-slot:avatar>
                <q-icon name="verified" color="green"></q-icon>
            </template>
            <div class="text-weight-medium">Certificado emitido y listo para descarga</div>
            <div class="text-caption">
                Su certificado ha sido procesado, firmado por todas las instancias correspondientes y está listo para descargar.
            </div>
        </q-banner>
        @else
        <q-banner class="bg-blue-1 text-blue-9 q-mb-md" dense rounded>
            <template v-slot:avatar>
                <q-icon name="info" color="blue"></q-icon>
            </template>
            <div class="text-weight-medium">Trámite en proceso</div>
            <div class="text-caption">
                Su trámite está siendo procesado. Recibirá notificaciones sobre el avance.
            </div>
        </q-banner>
        @endif

        {{-- Hay un trámite completado --}}
        <div class="row q-col-gutter-md">
            {{-- Columna izquierda: Información --}}
            <div class="col-12 col-lg-8">
                <q-card flat bordered>
                    <q-card-section class="bg-green-1">
                        <div class="text-h6 text-green-9">
                            <q-icon name="check_circle" size="sm" class="q-mr-sm"></q-icon>
                            Trámite completado
                        </div>
                    </q-card-section>
                    
                    <q-card-section>
                        <q-list bordered separator>
                            <q-item>
                                <q-item-section>
                                    <q-item-label caption>Número de trámite</q-item-label>
                                    <q-item-label class="text-weight-medium">#{{ $tramiteCompletado->id }}</q-item-label>
                                </q-item-section>
                            </q-item>
                            
                            <q-item>
                                <q-item-section>
                                    <q-item-label caption>Tipo de certificado</q-item-label>
                                    <q-item-label>
                                        <q-badge color="blue">{{ $tramiteCompletado->tipo }}</q-badge>
                                    </q-item-label>
                                </q-item-section>
                            </q-item>
                            
                            <q-item>
                                <q-item-section>
                                    <q-item-label caption>Fecha</q-item-label>
                                    <q-item-label>{{ $tramiteCompletado->fecha }}</q-item-label>
                                </q-item-section>
                            </q-item>
                            
                            <q-item>
                                <q-item-section>
                                    <q-item-label caption>Estado</q-item-label>
                                    <q-item-label>
                                        <q-badge :color="'{{ $tramiteCompletado->estado === 'EMITIDO' ? 'green' : 'blue' }}'">
                                            {{ $tramiteCompletado->estado }}
                                        </q-badge>
                                    </q-item-label>
                                </q-item-section>
                            </q-item>
                        </q-list>
                    </q-card-section>

                    <q-separator></q-separator>
                    <q-card-actions align="right">
                        <q-btn 
                            color="primary" 
                            icon="add" 
                            label="Nueva solicitud"
                            :href="'{{ route('certificados.certificaciones.alumno.solicitudes.create', [$alumno]) }}'"
                        ></q-btn>
                    </q-card-actions>
                </q-card>
            </div>

            {{-- Columna derecha: Documentos --}}
            <div class="col-12 col-lg-4">
                <q-card flat bordered>
                    <q-card-section class="bg-grey-2">
                        <div class="text-h6">
                            <q-icon name="folder" size="sm" class="q-mr-sm"></q-icon>
                            Documentos
                        </div>
                    </q-card-section>
                    
                    <q-card-section>
                        <q-list bordered separator>
                            {{-- Certificado Final (solo si está EMITIDO) --}}
                            @if($tramiteCompletado->estado === 'EMITIDO' && $tramiteCompletado->getCertificadoFinal())
                            <q-item class="bg-green-1">
                                <q-item-section avatar>
                                    <q-icon name="verified" color="green" size="md"></q-icon>
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label class="text-weight-medium">Certificado de Estudios</q-item-label>
                                    <q-item-label caption class="text-positive">
                                        <q-icon name="check_circle" size="xs"></q-icon>
                                        Listo para descargar
                                    </q-item-label>
                                </q-item-section>
                                <q-item-section side>
                                    <q-btn 
                                        flat
                                        round
                                        dense
                                        icon="download" 
                                        color="green"
                                        href="{{ $tramiteCompletado->getCertificadoFinalUrl() }}"
                                        target="_blank"
                                    >
                                        <q-tooltip>Descargar certificado final</q-tooltip>
                                    </q-btn>
                                </q-item-section>
                            </q-item>
                            @endif

                            {{-- Consolidado de Notas --}}
                            <q-item>
                                <q-item-section avatar>
                                    <q-icon name="description" color="blue" size="md"></q-icon>
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label>Consolidado de Notas</q-item-label>
                                    @if($tramiteCompletado->consolidado_url)
                                        <q-item-label caption class="text-positive">
                                            <q-icon name="check_circle" size="xs"></q-icon>
                                            Disponible
                                        </q-item-label>
                                    @else
                                        <q-item-label caption>
                                            <q-badge color="grey" label="No disponible"></q-badge>
                                        </q-item-label>
                                    @endif
                                </q-item-section>
                                @if($tramiteCompletado->consolidado_url)
                                <q-item-section side>
                                    <q-btn 
                                        flat
                                        round
                                        dense
                                        icon="download" 
                                        color="primary"
                                        href="{{ $tramiteCompletado->getConsolidadoVerificacionUrl() }}"
                                        target="_blank"
                                    >
                                        <q-tooltip>Ver/Descargar</q-tooltip>
                                    </q-btn>
                                </q-item-section>
                                @endif
                            </q-item>

                            {{-- Constancia de No Adeudo --}}
                            <q-item>
                                <q-item-section avatar>
                                    <q-icon name="library_books" color="green" size="md"></q-icon>
                                </q-item-section>
                                <q-item-section>
                                    <q-item-label>Constancia de No Adeudo</q-item-label>
                                    @if($tramiteCompletado->no_adeudo_biblioteca_url)
                                        <q-item-label caption class="text-positive">
                                            <q-icon name="check_circle" size="xs"></q-icon>
                                            Disponible
                                        </q-item-label>
                                    @else
                                        <q-item-label caption>
                                            <q-badge color="grey" label="No disponible"></q-badge>
                                        </q-item-label>
                                    @endif
                                </q-item-section>
                                @if($tramiteCompletado->no_adeudo_biblioteca_url)
                                <q-item-section side>
                                    <q-btn 
                                        flat
                                        round
                                        dense
                                        icon="download" 
                                        color="primary"
                                        href="{{ $tramiteCompletado->getNoAdeudoBibliotecaVerificacionUrl() }}"
                                        target="_blank"
                                    >
                                        <q-tooltip>Ver/Descargar</q-tooltip>
                                    </q-btn>
                                </q-item-section>
                                @endif
                            </q-item>
                        </q-list>
                    </q-card-section>
                </q-card>
            </div>
        </div>

    @else
        {{-- No hay trámites --}}
        <q-card flat bordered>
            <q-card-section class="text-center q-pa-xl">
                <q-icon name="description" size="96px" color="grey-5" class="q-mb-md"></q-icon>
                <div class="text-h5 q-mb-md text-grey-7">No tiene solicitudes registradas</div>
                <p class="text-body2 text-grey-6 q-mb-lg">
                    Puede iniciar una nueva solicitud de certificado de estudios haciendo clic en el botón de abajo.
                </p>
                <q-btn 
                    color="primary" 
                    size="lg"
                    icon="add_circle" 
                    label="Iniciar nueva solicitud"
                    unelevated
                    :href="'{{ route('certificados.certificaciones.alumno.solicitudes.create', [$alumno]) }}'"
                ></q-btn>
            </q-card-section>
        </q-card>

        {{-- Información adicional --}}
        <q-card flat bordered class="q-mt-md">
            <q-card-section>
                <div class="text-h6 q-mb-md">
                    <q-icon name="help_outline" color="primary" class="q-mr-sm"></q-icon>
                    ¿Qué necesito para solicitar un certificado?
                </div>
                
                <q-list>
                    <q-item>
                        <q-item-section avatar>
                            <q-icon name="photo_camera" color="primary"></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Fotografía reciente</q-item-label>
                            <q-item-label caption>Formato JPG o PNG, tamaño máximo 5MB</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon name="assignment" color="primary"></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Tipo de certificado</q-item-label>
                            <q-item-label caption>Completo (todos los cursos) o Parcial (cursos seleccionados)</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section avatar>
                            <q-icon name="schedule" color="primary"></q-icon>
                        </q-item-section>
                        <q-item-section>
                            <q-item-label>Tiempo de procesamiento</q-item-label>
                            <q-item-label caption>El trámite será procesado en un plazo de 5 a 7 días hábiles</q-item-label>
                        </q-item-section>
                    </q-item>
                </q-list>
            </q-card-section>
        </q-card>
    @endif
@endsection

@section('js')
    <script>
        new Vue({
            el: '#app',
            data: {
                alumnoId: '{{ $alumno->getId() }}',
            },
            methods: {
                recargarPagina: function() {
                    window.location.reload();
                }
            }
        });
    </script>
@endsection
