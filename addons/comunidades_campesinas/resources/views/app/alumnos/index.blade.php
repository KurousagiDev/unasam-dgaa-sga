@extends('comunidades-campesinas::layouts.app')

@section('header')
<div class="content__wrap">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Buscar alumnos</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Búsqueda de Alumnos</h1>
    <p class="lead">Utilice el buscador para encontrar un alumno por su código, nombre o escuela.</p>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4" id="form_search">
            <div class="col-md-4">
                <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="Buscar por código o nombre">
            </div>
            <div class="col-md-4">
                <select name="escuela" class="form-select">
                    <option value="">— Todas las escuelas —</option>
                    @foreach ($escuelas as $e)
                        <option value="{{ $e->Escuela }}" {{ request('escuela') == $e->Escuela ? 'selected' : '' }}>
                            {{ $e->Descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary" type="submit">
                    <i class="pli-magnifi-glass"></i> Buscar
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table id="tabla-alumnos" class="table table-bordered table-striped table-hover text-nowrap align-middle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Escuela</th>
                        <th>Comunidad</th>
                        <th>Cohorte</th>
                        <th class="text-center">Ficha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alumnos as $a)
                        <tr>
                            <td>{{ $a->codigo }}</td>
                            <td>{{ $a->nombre }}</td>
                            <td>{{ $a->escuela }}</td>
                            <td>{{ $a->comunidad ?? '—' }}</td>
                            <td>{{ $a->cohorte }}</td>
                            <td class="text-center">
                                <a href="{{ route('comunidades-campesinas.alumnos.ficha', $a->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="pli-information"></i> Ver ficha
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($alumnos->isEmpty())
                <div class="alert alert-warning mt-3">No se encontraron resultados con los filtros aplicados.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        new DataTable('#tabla-alumnos', {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
            },
            dom: 'lBfrtip',
            pageLength: 25
        });
    });
</script>
@endsection
