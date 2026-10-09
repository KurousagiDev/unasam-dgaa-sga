@extends('layouts.nifty3.app')
@section('pagetitle', 'Documentos de normativa')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Administración</a></li>
            <li class="breadcrumb-item active" aria-current="page">Documentos normativa</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Documentos de normativa</h1>
    <p class="lead">Sube el cronograma, la directiva del semestre y el reglamento de gestión de pregrado.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Carga de archivos PDF</h5>

                    <form method="POST" action="{{ route('documentos_normativa.store') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="semestre" class="form-label">Semestre</label>
                                <select id="semestre" name="semestre" class="form-select" required
                                        onchange="window.location='{{ route('documentos_normativa.index') }}?semestre=' + encodeURIComponent(this.value)">
                                    @foreach ($semestres as $s)
                                        <option value="{{ $s->Semestre }}" {{ (string) $semestre === (string) $s->Semestre ? 'selected' : '' }}>
                                            {{ $s->Semestre }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Por defecto el semestre activo. Afecta cronograma y directiva.</div>
                            </div>
                        </div>

                        <hr>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="cronograma" class="form-label">Cronograma</label>
                                <input type="file" id="cronograma" name="cronograma" class="form-control" accept=".pdf,application/pdf">
                                <div class="form-text">
                                    Se guardará como <code>res/cronogramas/{{ $semestre }}.pdf</code>
                                    @if ($existeCronograma)
                                        · <a href="/res/cronogramas/{{ $semestre }}.pdf" target="_blank">Ver actual</a>
                                    @else
                                        · <span class="text-muted">Sin archivo para este semestre</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="directiva" class="form-label">Directiva</label>
                                <input type="file" id="directiva" name="directiva" class="form-control" accept=".pdf,application/pdf">
                                <div class="form-text">
                                    Se guardará como <code>res/cronogramas/directiva_{{ $semestre }}.pdf</code>
                                    @if ($existeDirectiva)
                                        · <a href="/res/cronogramas/directiva_{{ $semestre }}.pdf" target="_blank">Ver actual</a>
                                    @else
                                        · <span class="text-muted">Sin archivo para este semestre</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="reglamento" class="form-label">Reglamento</label>
                                <input type="file" id="reglamento" name="reglamento" class="form-control" accept=".pdf,application/pdf">
                                <div class="form-text">
                                    Se guardará como <code>manual/reglamento_gestion_pregrado.pdf</code>.
                                    El vigente pasa a <code>_old</code>.
                                    @if ($existeReglamento)
                                        · <a href="/manual/reglamento_gestion_pregrado.pdf" target="_blank">Ver actual</a>
                                    @endif
                                    @if ($existeReglamentoOld)
                                        · <a href="/manual/reglamento_gestion_pregrado_old.pdf" target="_blank">Ver anterior</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Subir archivos</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
