@extends('integracion::layouts.app')
@section('pagetitle', 'Integración API - Admisión pregrado')
{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('integracion.admision.index') }}">Admisión pregrado</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inicio</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Listado general de no ingresantes</h1>
    <p class="lead">
        APIs para la integración del Sistema de admisión pregrado
    </p>
@endsection
{{-- Contenido --}}
@section('content')

    <div class="row">
        <div class="col-12 col-xxl-10 offset-xxl-1">
            <div class="card">
                <div class="card-body">
                    <form class="row">
                        <div class="col-12 col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="escuela_id" onchange="this.closest('form').submit()">
                                    @foreach (user()->escuelas as $escuela)
                                        <option value="{{ $escuela->id }}" {{ $escuela->id == $escuela_id ? 'selected' : '' }}>{{ $escuela->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Escuela</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="admision_id" onchange="this.closest('form').submit()">
                                    @foreach (DB::connection('admision')->table('admisions')->orderBy('nombre', 'desc')->get() as $admision)
                                        <option value="{{ $admision->id }}" {{ $admision->id == $admision_id ? 'selected' : '' }}>{{ $admision->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect">Proceso de admisión</label>
                            </div>
                        </div>
                    </form>
                    <hr>
                    @if ($datos->count() > 0)
                        <div class="row">
                            <div class="col-12">
                                <h3 class="card-title">Datos</h3>
                            </div>
                            <div class="col-12 table-responsive">
                                <table class="table table-bordered" id="tabla_datos">
                                    <thead>
                                        <tr>
                                            <th class="text-center"></th>
                                            @foreach ($datos->first() as $key => $dato)
                                                <th>{{ ucfirst($key) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($datos->take(200) as $dato)
                                            <tr>
                                                <td class="text-center">
                                                    <a target="_blank" class="btn btn-xs btn-primary" href="{{ route('integracion.admision.ingresante', $dato->id) }}">Ver</a>
                                                </td>
                                                @foreach ($datos->first() as $key => $d)
                                                    <td>{{ $dato->$key }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    No se han encontrado datos
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#tabla_datos').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                },
                buttons: [
                    'copy', 'excelHtml5', 'pdf'
                ],
                dom: 'lBfrtip',
            });
        });
    </script>
@endsection
