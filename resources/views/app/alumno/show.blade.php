@extends('layouts.nifty3.app')
@section('pagetitle', 'Alumno - ' . $alumno->codigo)
{{-- Titulo --}}
@section('title')
    <div class="d-md-flex align-items-start">
        <figure class="m-0">
            <div class="d-inline-flex align-items-center position-relative pt-xl-5 mb-3">
                <div class="flex-shrink-0">
                    <img class="img-xl rounded-circle" src="/res/fotos/{{ $alumno->alumno }}.jpg" alt="Profile Picture" loading="lazy"
                         onerror="{{ 'this.src="' . asset('images/av' . (!$alumno->Varon ? '8' : '1') . '.png' . '"') }}">
                </div>
                <div class="flex-grow-1 ms-4">
                    <h3>{{ $alumno->NombreCompleto }}</h3>
                    <p class="text-muted m-0">{{ $alumno->codigo }}</p>
                </div>
            </div>

            <blockquote class="blockquote">
                <p>{{ $alumno->escuela->nombre }}</p>
            </blockquote>
            <figcaption class="blockquote-footer mb-xl-0">
                Facultad de {{ ucwords(strtolower($alumno->escuela->facultad->nombre)) }}
            </figcaption>
        </figure>
        <div class="d-inline-flex justify-content-end pt-xl-5 gap-2 ms-auto">
            <a href="{{ route('alumno.resumen_academico', $alumno) }}" class="btn btn-outline-primary text-nowrap">Resumen académico</a>
            <a href="{{ route('alumno.edit', $alumno) }}" class="btn btn-light text-nowrap">Editar perfil</a>
            {{-- }} <button class="btn btn-success text-nowrap">Activo</button> --}}
        </div>
    </div>
@endsection
{{-- Contenido --}}
@section('content')

    <div class="d-md-flex gap-4">
        <!-- Sidebar -->
        <div class="w-md-250px flex-shrink-0 mb-3">

            <h5>Datos personales</h5>
            <ul class="list-unstyled mb-3">
                <li class="mb-2"><i class="psi-map-marker-2 fs-5 me-3"></i> {{ $alumno->Direccion == '' ? 'Desconocida' : $alumno->Direccion }} </li>
                <li class="mb-2"><i class="psi-envelope-2 fs-5 me-3"></i> {{ $alumno->Email == '' ? 'Desconocida' : $alumno->Email }} </li>
                <li class="mb-2"><i class="psi-mail-with-at-sign fs-5 me-3"></i>
                    {{ $alumno->correo_institucional == '' ? 'Desconocida' : $alumno->correo_institucional }} </li>
                <li class="mb-2"><i class="psi-telephone-2 fs-5 me-3"></i> {{ $alumno->Telefono == '' ? 'Desconocida' : $alumno->Telefono }} </li>
                <li class="mb-2"><i class="psi-telephone fs-5 me-3"></i> {{ $alumno->Celular == '' ? 'Desconocida' : $alumno->Celular }} </li>
                <li class="mb-2"><i class="psi-id-card fs-5 me-3"></i> {{ $alumno->Dni == '' ? 'Desconocida' : $alumno->Dni }} </li>
            </ul>


            <h5 class="mt-5">Estado</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="#"
                   class="btn btn-xs {{ $alumno->Activo ? 'btn-secondary' : 'btn-outline-light' }} text-nowrap">{{ $alumno->Activo ? 'Activo' : 'Inactivo' }}</a>
                @if (isset($cursos))
                    <a href="#"
                       class="btn btn-xs {{ count($cursos) > 0 ? 'btn-info' : 'btn-outline-light' }} text-nowrap">{{ count($cursos) > 0 ? 'Matriculado' : 'No Matriculado' }}</a>
                @endif
                <a href="#" class="btn btn-xs btn-primary text-nowrap">Currícula {{ $alumno->Curricula }}</a>
            </div>
        </div>
        <!-- END : Sidebar -->

        <div class="vr d-none"></div>

        <!-- Content -->
        <div class="flex-fill">
            <div class="row g-3">
                @if (session('status'))
                    <div class="col-12">
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif
                @if ($alumno->pronabec)
                    <div class="col-12 col-sm-12 col-xl-10 offset-xl-1">
                        <div class="card">
                            <a href="https://becas.pronabec.gob.pe/bperm" target="_blank">
                                <img src="/images/bg/bg_pronabec_20252.png" style="width: 100%" alt="Beca Permanencia PRONABEC 2025">
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xl-10 offset-xl-1">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title text-primary">Beca Permanencia PRONABEC 2025</h4>
                                <p class="card-text">¡Culmina tus estudios universitarios sin preocupaciones económicas!</p>
                                
                                <h5 class="mt-4">Requisitos:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="psi-check text-success me-2"></i>Tener nacionalidad peruana</li>
                                    <li><i class="psi-check text-success me-2"></i>Ser estudiante de una universidad pública elegible con matrícula vigente del 2.º ciclo o año académico en adelante</li>
                                    <li><i class="psi-check text-success me-2"></i>Acreditar buen rendimiento académico: medio superior, como mínimo</li>
                                    <li><i class="psi-check text-success me-2"></i>Acreditar condición de pobreza o pobreza extrema, según el Sisfoh del Ofis</li>
                                </ul>

                                <h5 class="mt-4">Condiciones Priorizables:</h5>
                                <ul class="list-unstyled">
                                    <li><i class="psi-star text-warning me-2"></i>Acreditar condición de pobreza extrema, según Sisfoh</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser víctima de la violencia ocurrida en el país durante los años 1980 y 2000</li>
                                    <li><i class="psi-star text-warning me-2"></i>Acreditar discapacidad</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser bombero activo o hijo de bomberos</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser voluntario reconocido por el Ministerio de la Mujer y Poblaciones Vulnerables</li>
                                    <li><i class="psi-star text-warning me-2"></i>Pertenecer a los distritos incorporados al ámbito del Huallaga o del Vraem</li>
                                    <li><i class="psi-star text-warning me-2"></i>Pertenecer a comunidades nativas amazónicas, campesinas o pueblo afroperuano</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser licenciado del Servicio Militar Voluntario</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser parte de la población beneficiaria de la Ley que promueve la protección integral de niñas, niños y adolescentes que se encuentran en situación de orfandad</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser parte de la población expuesta a metales pesados y otras sustancias químicas</li>
                                    <li><i class="psi-star text-warning me-2"></i>Ser agente comunitario de salud</li>
                                    <li><i class="psi-star text-warning me-2"></i>Haber crecido en desprotección familiar</li>
                                </ul>

                                <div class="text-center mt-4">
                                    <a href="https://becas.pronabec.gob.pe/bperm" target="_blank" class="btn btn-primary btn-lg me-3">
                                        <i class="psi-external-link me-2"></i>Postular a la Beca
                                    </a>
                                    <a href="{{ route('pages.alumno.constancia_pronabec_20252', [$alumno]) }}" class="btn btn-info btn-lg">
                                        <i class="psi-diploma-2 me-2"></i>Emitir Constancia de Rendimiento
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- TEMPORAL_MATRICULA_ESPECIAL: acceso directo desde ficha --}}
                @if (
                    user()->can('matricular', $alumno) &&
                    (string) $alumno->Escuela === '37' &&
                    (string) $alumno->Curricula === '01' &&
                    \Illuminate\Support\Str::startsWith((string) $alumno->codigo, '251.37')
                )
                    <div class="col-12">
                        <div class="card mb-3 border-info">
                            <div class="card-body">
                                <h2>Matrícula especial disponible</h2>
                                <p>El alumno cumple las condiciones para el proceso temporal de matrícula especial.</p>
                                <div class="d-flex flex-wrap justify-content-end">
                                    <a href="{{ route('alumno.matricula_especial.create', [$alumno]) }}"
                                       class="btn btn-sm btn-info" type="submit"><i
                                           class="psi-right-4 icon-fw"></i> Ir a matrícula especial
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if (user()->can('prematricular', $alumno))
                    <div class="col-12 col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2>La prematrícula para el ciclo {{ $semestre }} está activa</h2>
                                <p>Para ingresar a la prematrícula haga click en el botón "Ir a la prematrícula" y seleccione los cursos que desea llevar</p>
                                <div class="d-flex flex-wrap justify-content-end">
                                    <a href="{{ route('alumno.prematricula.create', [$alumno]) }}"
                                       class="btn btn-sm btn-secondary " type="submit"><i
                                           class="psi-right-4 icon-fw"></i> Ir a la prematrícula
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif
                @if (user()->can('matricular', $alumno))
                    <div class="col-12 col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2>La matrícula para el ciclo {{ $semestre }} está activa</h2>
                                <p>Para ingresar a la matrícula haga click en el botón "Ir a la matrícula" y seleccione los cursos que desea llevar</p>
                                <div class="d-flex flex-wrap justify-content-end">
                                    <a href="{{ route('alumno.matricula.index', [$alumno]) }}"
                                       class="btn btn-sm btn-primary " type="submit"><i
                                           class="psi-right-4 icon-fw"></i> Ir a la matrícula
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif
               
            </div>
            @if ($cursos->count() > 0 && !config('settings.prematricula'))
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-3">
                            <div class="card-body">
                                @if (!$validacion)
                                    <h2 class="text-center text-danger">Su matrícula aún NO ha sido validada</h2>
                                @else
                                    <h2 class="text-center text-success">Su matrícula ya ha sido validada, todo está en orden.</h2>
                                @endif

                                @if (!$validacion)
                                    <h5>
                                        Recuerde que el proceso de validación de matrícula es obligatorio y debe ser realizado en las fechas establecidas según
                                        el
                                        cronograma.
                                    </h5>
                                    @if (user()->can('puede_registrar_recibos', $alumno))
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <p>
                                                    De haber pagado en la tesorería de la UNASAM, debe seleccionar sus recibos de pago en el botón
                                                    <span class="fw-bold">"Seleccionar recibos de pago en tesorería"</span>
                                                </p>
                                                <div class="d-flex flex-wrap justify-content-center">
                                                    <a href="{{ route('alumno.recibos.create', [$alumno]) }}"
                                                       class="btn btn-sm btn-outline-info " type="submit"> Seleccionar recibos de pago en tesorería
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <p>
                                                    De haber pagado por otros medios debe subir una imagen escaneada de su váucher o recibo de pago en la opción
                                                    <strong>"Registrar recibos externos"</strong>
                                                </p>
                                                <div class="d-flex flex-wrap justify-content-center">
                                                    <a href="{{ route('alumno.voucher.create', [$alumno, $semestre]) }}"
                                                       class="btn btn-sm btn-outline-info " type="submit"> Registrar recibos externos
                                                    </a>
                                                </div>

                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <h5>
                                        El proceso de validación de matrícula ha sido completado satisfactoriamente, puede ver sus recibos de pago o su ficha de
                                        matrícula en los siguientes enlaces:
                                    </h5>
                                    <p>
                                        Recuerde imprimir su ficha de matrícula y conservar una copia en un lugar seguro.
                                    </p>
                                    <div class="row">
                                        <div class="col-12 col-sm-6">
                                            <div class="d-flex flex-wrap justify-content-center">
                                                <a href="{{ route('alumno.matricula.show', [$alumno, $semestre]) }}"
                                                   class="btn btn-sm btn-outline-primary " type="submit"> Ver ficha de matrícula
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <div class="d-flex flex-wrap justify-content-center">
                                                <a href="{{ route('alumno.recibos.index', [$alumno, 'semestre' => $semestre]) }}"
                                                   class="btn btn-sm btn-outline-primary " type="submit"> Ver recibos registrados
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <hr>
                                <div class="row g-3">

                                    @if (!$validacion)
                                        @if (!$fecha_final_validacion)
                                            <div class="col-12">
                                                <div class="alert alert-danger mb-0">
                                                    <h2 class="alert-heading">
                                                        <span class="fw-lighter">No se tiene establecida una fecha final para la validación de
                                                            matrícula.</span>
                                                    </h2>
                                                </div>
                                            </div>
                                        @else
                                            <div class="col-12">
                                                <div class="alert alert-danger mb-0">
                                                    <h2 class="alert-heading">
                                                        <span class="fw-lighter">El proceso de validación cierra </span>
                                                        <span class="fw-bold">{{ Carbon::parse($fecha_final_validacion)->diffForHumans() }}</span>, <span
                                                              class="fw-lighter">el
                                                            día</span>
                                                        <span class="fw-bold">{{ Carbon::parse($fecha_final_validacion)->format('d/m/Y') }}</span>
                                                    </h2>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                    @if ($cursos->count() > 0)
                                        @if (($vouchers->count() > 0 && !$validacion) || !$fecha_final_validacion)
                                            <div class="col-12">
                                                <div class="alert alert-info pb-0">
                                                    Usted está matriculado en <span class="fw-bold">{{ $cursos->count() }}</span> cursos y debe pagar un total
                                                    de
                                                    <span
                                                          class="fw-bold lead">S/{{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre), 2) }}</span>.
                                                    <br>
                                                    Se ha registrado pagos por un monto de <span
                                                          class="fw-bold lead">S/{{ number_format($vouchers->sum('monto'), 2) }}</span>.<br>
                                                    De los cuales:
                                                    <ul>
                                                        @if ($vouchers->where('externo', false)->count() > 0)
                                                            <li>
                                                                <span class="fw-bold">
                                                                    S/{{ number_format($vouchers->where('externo', false)->sum('monto'), 2) }}</span>
                                                                fueron por medios externos
                                                            </li>
                                                        @endif
                                                        @if ($vouchers->where('externo', true)->count() > 0)
                                                            <li>
                                                                <span class="fw-bold">
                                                                    S/{{ number_format($vouchers->where('externo', true)->sum('monto'), 2) }}</span>
                                                                fueron en tesorería
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                No se encuentra matriculado este semestre
                                            </div>
                                        </div>
                                    @endif

                                    @if ($validacion)
                                        <div class="col-12">
                                            <div class="alert alert-success">
                                                Su matrícula fue validada por <span class="fw-bold">{{ $validacion->validador->NombreCompleto }}</span>
                                                en fecha y hora
                                                <span class="fw-bold">{{ Carbon::parse($validacion->fecha_validacion)->format('d/m/Y h:i A') }}</span>, con
                                                <span class="fw-bold">{{ $validacion->cursos }}</span> curso(s) registrados.
                                                @if (user()->administrador())
                                                    <br>
                                                    Actualmente se tienen registrados pagos por
                                                    S/{{ number_format($cursos->sum('costo_creditos') + $alumno->getCostoMatricula($semestre), 2) }}
                                                    y se calcula un costo total de S/{{ number_format($vouchers->sum('monto'), 2) }} por los cursos
                                                    matriculados.
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        </div>
        <!-- END : Content -->
    </div>
@endsection
{{-- Custom Imports --}}

@section('js')
    <script>
        document.getElementById("content_header").classList.add('class', 'rounded-0');
        document.getElementById("content_header").classList.remove('class', 'overlapping');
        document.getElementById("root").classList.add('class', 'sb--pinned');
        //document.getElementById("root").classList.add('class', 'sb--unite');
    </script>
@endsection

@section('sidebar')
    <aside class="sidebar">
        <div class="sidebar__inner scrollable-content">
            <div class="sidebar__wrap">

                <h5 class="px-3">Documentos</h5>
                <div class="list-group list-group-borderless">
                    <a href="{{ route('alumno.rci.show', [$alumno]) }}" class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-teal ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-diploma-2 fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">RCI</div>
                            <div class="badge bg-light text-dark">Record Curricular Integral</div>
                        </div>
                    </a>
                    <a href="{{ route('alumno.matricula.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-primary ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-id-card fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Ficha de matrícula</div>
                            <div class="badge bg-light text-dark">Cursos matriculados</div>
                        </div>
                    </a>

                    <a href="{{ route('alumno.horario.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-purple ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-calendar-3 fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Horario personalizado</div>
                            <div class="badge bg-light text-dark">Ver cruces de horarios</div>
                        </div>
                    </a>

                    <a href="{{ route('alumno.consolidado_notas.show', [$alumno, $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-danger ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-open-book fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Consolidado histórico</div>
                            <div class="badge bg-light text-dark">Historial de matrículas</div>
                        </div>
                    </a>


                    <a href="{{ route('alumno.reporteInasistencias', [$alumno, 'semestre' => $semestre]) }}"
                       class="list-group-item list-group-item-action d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="img-sm bg-warning ratio ratio-1x1 text-white rounded-circle m-1 p-4">
                                <div class="d-flex align-items-center justify-content-center psi-notepad fs-2"></div>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h6 d-block mb-2 text-decoration-none">Asistencia</div>
                            <div class="badge bg-light text-dark">Sesiones y semanas</div>
                        </div>
                    </a>


                </div>

                <h5 class="d-flex mt-5 px-3">Enlaces rápidos</h5>
                <div class="list-group list-group-borderless">
                    <a href="/tutoria" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-success rounded-circle p-1 me-2"></span>
                        Tutoría
                    </a>
                    <a href="/tesoreria" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-info rounded-circle p-1 me-2"></span>
                        Tesorería
                    </a>
                    <a href="/sva" class="list-group-item list-group-item-action text-reset">
                        <span class="d-inline-block bg-warning rounded-circle p-1 me-2"></span>
                        Campus (SVA)
                    </a>
                </div>

            </div>
        </div>
    </aside>
@endsection

@section('js')
    <script>
        document.getElementById('tema').value = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
    </script>
@endsection