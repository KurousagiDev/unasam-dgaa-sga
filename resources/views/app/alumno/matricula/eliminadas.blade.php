@extends('layouts.nifty3.app')
@section('pagetitle', 'Matrícula - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('alumno.matricula.index', $alumno) }}">Matrícula</a></li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Matrículas Eliminadas</h1>
            <p class="lead">
                Vea los registros que se eliminaron de su matrícula y el motivo por el que se le retiró.
            </p>
        </div>

    </div>

@endsection

{{-- Content --}}
@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Matrículas eliminadas</h5>
                    <div class="row">
                        <div class="col-12 col-sm-4 col-md-3">
                            <form id="form_semestre">
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="semestres" aria-label="Semestre" name="semestre"
                                            onchange="document.getElementById('form_semestre').submit();">
                                        @foreach ($alumno->semestres_estudiados as $s)
                                            <option value="{{ $s->id }}" {{ $s->id === $semestre ? 'selected' : '' }}>{{ $s->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="semestres">Semestre: </label>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-sm-8 col-md-9">
                            <div class="alert alert-light">
                                Seleccione un semestre para ver las matrículas que fueron eliminadas, también puede ver la fecha y hora de su eliminación y el
                                motivo por el cual sucedió. Solo se muestra el registro más reciente por cada uno de los cursos.
                            </div>
                        </div>
                        <div class="col-12 table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center">Curso</th>
                                        <th width="35%" class="text-center">Registro</th>
                                        <th width="35%" class="text-center">Eliminación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($matriculas_eliminadas as $matricula)
                                        <tr>
                                            <td>
                                                <div class="d-flex">
                                                    <div class="fw-bolder flex-grow-1">{{ $matricula->curso->nombre }}</div>
                                                    <div class="text-nowrap flex-shrink-0 ms-2">
                                                        <div class="h6 m-0 fw-light"
                                                             data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                             data-bs-original-title="Sección - Grupo">
                                                            {{ $matricula->seccion }} - {{ $matricula->grupo }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex">
                                                    <small class="text-muted flex-grow-1">{{ $matricula->curso->curricula }}
                                                        {{ $matricula->curso->codigo }}</small>
                                                    <div class="text-nowrap flex-shrink-0">
                                                        <div class="fw-light font-monospace text-muted"
                                                             data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                             data-bs-original-title="Ciclo - Créditos - Tipo">
                                                            {{ trim($matricula->curso->ciclo->romano) }}-{{ $matricula->curso->creditos }}-{{ $matricula->curso->tipo }}
                                                        </div>
                                                    </div>
                                                    <!--div class="flex-shrink-0">
                                                            <div class="badge bg-info">Ciclo: {{ trim($matricula->curso->ciclo->romano) }}</div>
                                                            <div class="badge bg-secondary">Créditos: {{ $matricula->curso->creditos }}</div>
                                                            <div class="badge bg-warning">Tipo: {{ $matricula->curso->tipo }}</div>
                                                        </!--div-->
                                                </div>
                                            </td>
                                            <td class="px-3 py-1">
                                                <div class="d-flex flex-column text-nowrap">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <div class="h6"><i class="psi-male me-1"></i>{{ $matricula->registrador->nombre }} </div>
                                                        <small class="ms-2"><i class="pli-clock me-1"></i>{{ $matricula->registrador->fecha }}</small>
                                                    </div>
                                                    <small class="text-muted fst-italic align-self-end">{{ $matricula->registrador->tipo }}</small>
                                                </div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <div class="d-flex flex-column">
                                                    <div class="d-flex w-100 justify-content-between text-nowrap">
                                                        <div class="h6"><i class="psi-male me-1"></i>{{ $matricula->eliminador->nombre }} </div>
                                                        <small class="ms-2"><i class="pli-clock me-1"></i>{{ $matricula->eliminador->fecha }}</small>
                                                    </div>
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <p class="mb-0 flex-grow-1">{{ $matricula->eliminador->razon }} </p>
                                                        <small
                                                               class="text-muted fst-italic align-self-end  flex-shrink-0">{{ $matricula->eliminador->tipo }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
{{-- Custom Imports --}}
@section('css')

@endsection
@section('js')
    <script>
        //document.getElementById("root").classList.add('class', 'sb--pinned');
    </script>
@endsection
