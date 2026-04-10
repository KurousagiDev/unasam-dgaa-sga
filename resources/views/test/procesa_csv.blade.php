@extends('layouts.nifty3.app')

@section('pagetitle', 'Dividir CSV en partes')

@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Procesar CSV</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Dividir CSV en archivos de 2&nbsp;500 líneas</h1>
    <p class="lead mb-0">Se repite la cabecera (primera línea) en cada parte. La descarga es un ZIP.</p>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12">
            @if (isset($errors) && count($errors) > 0)
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Opción 1: Subir archivo CSV</h5>
                    <p class="text-muted">
                        Seleccione un archivo CSV. Se dividirá en partes de 2&nbsp;500 líneas
                        (incluyendo cabecera en cada parte) y se descargará un ZIP.
                    </p>
                    <form action="{{ route('test.procesaCSV') }}" method="post" enctype="multipart/form-data" class="needs-validation">
                        {!! csrf_field() !!}
                        <input type="hidden" name="source" value="upload">
                        <div class="mb-3">
                            <label for="csv" class="form-label">Archivo CSV</label>
                            <input type="file" class="form-control" id="csv" name="csv" accept=".csv,text/csv,text/plain" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Subir, procesar y descargar ZIP</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Opción 2: Procesar archivo local</h5>
                    <p class="text-muted">
                        Se procesará el archivo <code>storage/app/alumnos.csv</code> y se generará un ZIP con partes de
                        2&nbsp;500 líneas (incluyendo cabecera en cada parte).
                    </p>
                    <form action="{{ route('test.procesaCSV') }}" method="post" enctype="multipart/form-data" class="needs-validation">
                        {!! csrf_field() !!}
                        <input type="hidden" name="source" value="storage">
                        <button type="submit" class="btn btn-primary">Procesar alumnos.csv y descargar ZIP</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
