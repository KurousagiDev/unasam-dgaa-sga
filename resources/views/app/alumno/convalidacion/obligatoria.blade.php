@extends('layouts.nifty3.app')
@section('pagetitle', 'Convalidación obligatoria - ' . $alumno->NombreCompleto)

{{-- Cabecera --}}
@section('title')
    <div class="d-md-flex">
        <div class="me-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('alumno.show', $alumno) }}">{{ $alumno->NombreCompleto }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a href="#">Convalidación obligatoria</a></li>
                </ol>
            </nav>
            <!-- END : Breadcrumb -->
            <h1 class="page-title mb-0 mt-2">Convalidación obligatoria</h1>
            <p class="lead">
                Realice y acepte el cambio de curricula para el semestre {{ $semestre }}
            </p>
        </div>
    </div>
@endsection


{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-12">
            <div class="card" disabled>
                <div class="card-body">
                    <h5 class="card-title">Cambio de curricula </h5>
                    <div class="alert alert-light">
                        <p>
                            Usted debe aceptar y realizar el cambio de su currícula para poder matricularse en el semestre {{ $semestre }}.
                        </p>
                        <p class="mb-0">
                            Haga click en el botón <span class="fw-bold">Aceptar</span> para continuar con el cambio de curricula.
                        </p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <h3 class="fw-lighter mb-0">Su resumen académico en la currícula: <span class="fw-bold fs-2">{{ $alumno->Curricula }}</span>
                            </h3>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-warning">
                                        <i class="pli-star fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $datos->obligatorios_aprobados }}</h5>
                                        <p class="mb-0">Créditos obligatorios aprobados</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-pink">
                                        <i class="pli-quill-2 fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $datos->electivos_aprobados }}</h5>
                                        <p class="mb-0">Créditos electivos aprobados</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-1 border-light mb-3 mb-xl-3">
                                <div class="card-body py-3 d-flex align-items-stretch">
                                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-start text-blue">
                                        <i class="pli-calculator-2 fs-1"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="h2 mb-0">{{ $datos->promedio_ponderado_acumulado }}</h5>
                                        <p class="mb-0">Promedio ponderado acumulado</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row g-3">
                        <div class="col-12">
                            <h3 class="fw-lighter mb-0">Será transferido a la currícula: <span class="fw-bold fs-1">{{ $curricula_nueva->Curricula }}</span>
                            </h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <p>Sus cursos aprobados en la currícula actual serán transferidos a la nueva currícula automaticamente de acuerdo al cuadro de equivalencias registrado
                                por su director de escuela.</p>
                        </div>
                        <form action="{{ route('alumno.convalidacion.obligatoria.store', $alumno) }}" method="POST" class="col-12 col-md-4 text-center">
                            {{ csrf_field() }}
                            <button class="btn btn-primary btn-lg rounded-pill shadow-lg">
                                <i class="psi-kangaroo me-2 fs-5"></i>
                                Aceptar y continuar
                                <i class="psi-penguin ms-2 fs-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById("root").classList.add('class', 'sb--pinned');
        document.getElementById("sidebar_button").style.display = "inline-flex";
    </script>
@endsection
