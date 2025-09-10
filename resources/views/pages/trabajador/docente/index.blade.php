@extends('layout.principal')
@section('pagetitle', 'Fichas de datos del docente')

{{-- Cabecera --}}
@section('title')
    <h1 class="page-header text-overflow">Mis fichas de datos</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{ url('/') }}">Inicio</a></li>
    <li><a href="{{ route('docente.index') }}">Fichas</a></li>
@endsection

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="panel panel-colorful-primary panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Mis fichas</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="form-group">
                        <a href="{{ route('trabajador.docente.create', $trabajador) }}"
                           class="btn btn-default btn-hover-primary btn-labeled fa fa-plus">
                            Agregar nuevo
                        </a>
                    </div>
                </div>
                <div class="col-md-12 table-responsive">
                    <table class="table table-bordered table-hover table-condensed" id="docentes_table"
                           style="width: 100%">
                        <thead>
                            <tr>
                                <th>Apellidos y nombres</th>
                                <th>Dni</th>
                                <th>Departamento Académico</th>
                                <th>Email</th>
                                <th>Semestre</th>
                                <th>Control</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fichas as $ficha)
                                <tr>
                                    <td>{{ $ficha->apellido_paterno }} {{ $ficha->apellido_materno }} {{ $ficha->nombres }}</td>
                                    <td>{{ $ficha->dni }}</td>
                                    <td>{{ $ficha->departamento ? $ficha->departamento->nombre : 'No registrado' }}</td>
                                    <td>{{ $ficha->email }}</td>
                                    <td>{{ $ficha->semestre }}</td>
                                    <td width="10%">
                                        <form action="{{ route('trabajador.docente.destroy', [$ficha->trabajador, $ficha]) }}"
                                              method="POST">
                                            {{ csrf_field() }}
                                            {{ method_field('DELETE') }}
                                            <div class="btn-group">
                                                <a href="{{ route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha]) }}"
                                                   data-original-title="Ver ficha" target="_blank"
                                                   class="add-tooltip btn btn-xs btn-default btn-hover-info btn-icon fa fa-search"></a>
                                                <a href="{{ route('trabajador.docente.show', [$ficha->trabajador, 'docente' => $ficha, 'op' => 'download']) }}"
                                                   data-original-title="Descargar"
                                                   class="add-tooltip btn btn-xs btn-default btn-hover-mint btn-icon fa fa-download"></a>
                                               {{-- <a href="{{ route('trabajador.docente.copy', [$ficha->trabajador, $ficha]) }}"
                                                   data-original-title="Copiar"
                                                   class="add-tooltip btn btn-default btn-hover-primary btn-xs btn-icon fa fa-copy"></a>
                                                --}}
                                            </div>
                                            @if ($ficha->semestre == config('settings')->semestre)
                                                <div class="btn-group">
                                                    {{--<a href="{{ route('trabajador.docente.edit', [$ficha->trabajador, $ficha]) }}"
                                                       data-original-title="Modificar"
                                                       class="add-tooltip btn btn-default btn-hover-primary btn-xs btn-icon fa fa-edit"></a>
                                                    --}}
                                                    <button type="submit" data-original-title="Eliminar"
                                                            class="add-tooltip btn btn-xs btn-default btn-hover-danger btn-icon fa fa-remove"></button>
                                                </div>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <link rel="stylesheet" href="{{ asset('css/plugins/datatables.css') }}">

@endsection
@section('js')
    <script src="{{ asset('js/plugins/datatables.js') }}"></script>
    <script>
        $('#docentes_table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.12/i18n/Spanish.json'
            }
        });

        @if (Session::has('message'))
            $.niftyNoty({
                type: '{{ Session::get('type') }}',
                container: "floating",
                title: '',
                message: '{{ Session::get('message') }}',
                closeBtn: true,
                timer: 3000
            });
        @endif
    </script>
@endsection
