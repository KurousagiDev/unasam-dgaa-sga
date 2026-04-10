@extends('layouts.nifty3.app')

@section('pagetitle', 'Actualización de datos laborales')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Actualización de datos laborales</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Actualización de trabajadores</h1>
    <p class="lead mb-0">Actualiza cargo administrativo, condición, dedicación y categoría por departamento académico.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="get" action="{{ route('trabajador.actualizacion-datos-laborales.index') }}" class="row g-3 align-items-end">
                        <div class="col-12 col-md-8">
                            <label for="departamento" class="form-label">Departamento académico</label>
                            <select name="departamento" id="departamento" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}" {{ (string) $departamentoId === (string) $departamento->id ? 'selected' : '' }}>
                                        {{ $departamento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary w-100">Cargar trabajadores</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if ($trabajadores)
            <div class="col-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Trabajador</th>
                                    <th>Nombre completo</th>
                                    <th>Cargo administrativo</th>
                                    <th>Condición</th>
                                    <th>Dedicación</th>
                                    <th>Categoría</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($trabajadores as $trabajador)
                                    <tr>
                                        <td>{{ $trabajador->Trabajador }}</td>
                                        <td>{{ $trabajador->NombreCompleto }}</td>
                                        <td>
                                            <form method="post" action="{{ route('trabajador.actualizacion-datos-laborales.update', $trabajador->Trabajador) }}" class="row g-2">
                                                {!! csrf_field() !!}
                                                {{ method_field('patch') }}
                                                <input type="hidden" name="departamento" value="{{ $departamentoId }}">
                                                <div class="col-12">
                                                    <select name="CargoAdministrativo" class="form-select form-select-sm">
                                                        <option value="">No definido</option>
                                                        @foreach ($cargos as $cargo)
                                                            <option value="{{ $cargo->CargoAdministrativo }}" {{ (string) $trabajador->CargoAdministrativo === (string) $cargo->CargoAdministrativo ? 'selected' : '' }}>
                                                                {{ $cargo->Descripcion }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="col-12">
                                                    <select name="Condicion" class="form-select form-select-sm">
                                                        <option value="">No definido</option>
                                                        @foreach ($condiciones as $condicion)
                                                            <option value="{{ $condicion->Condicion }}" {{ (string) $trabajador->Condicion === (string) $condicion->Condicion ? 'selected' : '' }}>
                                                                {{ $condicion->Descripcion }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="col-12">
                                                    <select name="Dedicacion" class="form-select form-select-sm">
                                                        <option value="">No definido</option>
                                                        @foreach ($dedicaciones as $dedicacion)
                                                            <option value="{{ $dedicacion->Dedicacion }}" {{ (string) $trabajador->Dedicacion === (string) $dedicacion->Dedicacion ? 'selected' : '' }}>
                                                                {{ $dedicacion->Descripcion }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                        </td>
                                        <td>
                                                <div class="col-12">
                                                    <select name="Categoria" class="form-select form-select-sm">
                                                        <option value="">No definido</option>
                                                        @foreach ($categorias as $categoria)
                                                            <option value="{{ $categoria->Categoria }}" {{ (string) $trabajador->Categoria === (string) $categoria->Categoria ? 'selected' : '' }}>
                                                                {{ $categoria->Descripcion }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                        </td>
                                        <td>
                                                <button type="submit" class="btn btn-success btn-sm w-100">Guardar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No se encontraron trabajadores para el departamento seleccionado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $trabajadores->appends(['departamento' => $departamentoId])->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
