@extends('layouts.nifty3.app')
@section('pagetitle', 'Plan de estudios - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Alumno</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Plan de estudios</li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Plan de estudios</h1>
            <p class="lead">
                Vea su plan curricular y el histórico de planes de su escuela y la universidad.
            </p>
        </div>

    </div>

@endsection

{{-- Content --}}
@section('content')
    <div class="row">
        @if ($alumno->curricula)
            <div class="col-12 col-md-4">
                <div class="card mb-1">
                    <div class="px-3 py-4 bg-teal text-white text-center rounded">
                        <i class="psi-diploma text-white text-opacity-75 display-4 my-3"></i>
                        <h4 class="text-white text-opacity-75">Plan de estudios vigente</h4>
                    </div>
                    <div class="pt-3 text-center">
                        <span class="h1 fw-light">{{ $alumno->curricula->Curricula }}</span>
                        <p>{{ utf8_encode($alumno->curricula->Descripcion) }}</p>
                        <small class="lh-1">Plan de estudios activo para el estudiante en {{$alumno->escuela->nombre}}</small>
                    </div>
                    <div class="py-3 text-center">
                        <div class="btn-group">
                            <a href="/escuela/{{$alumno->Escuela}}/plancurricular/{{$alumno->Curricula}}" class="btn btn-outline-secondary rounded-pill rounded-end">Ver cursos en currícula</a>
                            <a href="" class="btn btn-outline-primary rounded-pill rounded-start">Ver el plan de estudios</a>
                        </div>
                    </div>
                    <div class="my-3 pt-3 d-flex justify-content-around border-top">
                        <div class="text-center">
                            <h4 class="mb-1">{{ $alumno->curricula->CreditosMinimosObligatorios }}</h4>
                            <small class="text-muted">Créditos<br>obligatorios</small>
                        </div>
                        <div class="text-center">
                            <h4 class="mb-1">{{ $alumno->curricula->CreditosMinimosElectivos }}</h4>
                            <small class="text-muted">Créditos<br>electivos</small>
                        </div>
                        <div class="text-center">
                            <h4 class="mb-1">{{ $alumno->curricula->Ciclo }}</h4>
                            <small class="text-muted">Ciclos</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Otros planes de estudio</h5>
                    <form id="form_escuela">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="escuelas" aria-label="Escuelas" name="escuela"
                                    onchange="document.getElementById('form_escuela').submit();">
                                @foreach ($escuelas as $s)
                                    <option value="{{ $s->id }}" {{ $s->id === $escuela ? 'selected' : '' }}>{{ $s->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="semestres">Escuela: </label>
                        </div>
                    </form>
                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Currícula</th>
                                        <th>Nombre</th>
                                        <th class="text-center">Creditos obligatorios</th>
                                        <th class="text-center">Creditos electivos</th>
                                        <th class="text-center">Ciclos</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($curriculas as $c)
                                        <tr>
                                            <td class="text-center">{{$c->Curricula}}</td>
                                            <td>{{utf8_encode($c->Descripcion)}}</td>
                                            <td class="text-center">{{$c->CreditosMinimosObligatorios}}</td>
                                            <td class="text-center">{{$c->CreditosMinimosElectivos}}</td>
                                            <td class="text-center">{{$c->Ciclo}}</td>
                                            <td class="text-center">
                                                @if($c->Vigente)
                                                <h5>
                                                    <span class="badge bg-primary d-block">Vigente</span>
                                                </h5>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/escuela/{{$c->Escuela}}/plancurricular/{{$c->Curricula}}" class="btn btn-outline-secondary">Ver cursos en currícula</a>
                                                    <a href="" class="btn btn-outline-primary">Ver el plan de estudios</a>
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

@endsection
