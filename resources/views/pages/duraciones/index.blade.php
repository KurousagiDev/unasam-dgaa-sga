@extends('layouts.nifty3.app')
@section('pagetitle', 'Duraciones')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Maestros</a></li>
            <li class="breadcrumb-item active" aria-current="page">Duraciones</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Duraciones de semestre</h1>
    <p class="lead">Catálogo de fechas de inicio y fin por semestre (sílabos).</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            @if (Session::has('flash_message'))
                <div class="alert alert-success">{{ Session::get('flash_message') }}</div>
            @endif
            @if (Session::has('flash_error'))
                <div class="alert alert-danger">{{ Session::get('flash_error') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Listado de duraciones</h5>
                        <a href="{{ route('duraciones.create') }}" class="btn btn-primary btn-sm">Nueva duración</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Semestre</th>
                                    <th>Fecha inicio</th>
                                    <th>Fecha fin</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($duraciones as $duracion)
                                    <tr>
                                        <td class="fw-semibold">{{ $duracion->semestre }}</td>
                                        <td>{{ $duracion->fecha_inicio ? $duracion->fecha_inicio->format('d/m/Y') : '—' }}</td>
                                        <td>{{ $duracion->fecha_fin ? $duracion->fecha_fin->format('d/m/Y') : '—' }}</td>
                                        <td class="text-center text-nowrap">
                                            <a href="{{ route('duraciones.edit', $duracion->id) }}"
                                               class="btn btn-sm btn-outline-primary">Editar</a>
                                            <form action="{{ route('duraciones.destroy', $duracion->id) }}"
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar la duración del semestre {{ $duracion->semestre }}?');">
                                                {{ csrf_field() }}
                                                {{ method_field('DELETE') }}
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No hay duraciones registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
