@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Roles</h1>
@endsection
@section('content')
    <div class="row">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Listado general - Roles</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="form-group">
                        <a href="{{ url('/rol/create') }}"
                           class="btn btn-primary btn-xs btn-labeled fa fa-plus" title="Nuevo formato rol">
                            Agregar</a>
                    </div>
                </div>
                <div class="table">
                    <table class="table table-bordered table-striped table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>S.No</th>
                            <th>ID</th>
                            <th width="50%">Descripción</th>
                            <th>Código</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{-- */$x=0;/* --}}
                        @foreach($rol as $item)
                            {{-- */$x++;/* --}}
                            <tr>
                                <td>{{ $x }}</td>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->descripcion }}</td>
                                <td>{{ $item->codigo }}</td>
                                <td>
                                    <a href="{{ url('/rol/' . $item->id) }}"
                                       class="btn btn-success btn-xs btn-icon fa fa-search" title="Ver"></a>
                                    <a href="{{ route('rol.permiso.index', $item)}}"
                                       class="btn btn-mint btn-xs btn-icon fa fa-unlock" title="Permisos"></a>
                                    <a href="{{ url('/rol/' . $item->id . '/edit') }}"
                                       class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                                    {!! Form::open([
                                        'method'=>'DELETE',
                                        'url' => ['/rol', $item->id],
                                        'style' => 'display:inline'
                                    ]) !!}
                                    {!! Form::button('', array(
                                            'type' => 'submit',
                                            'class' => 'btn btn-danger btn-xs btn-icon fa fa-trash',
                                            'title' => 'Eliminar',
                                            'onclick'=>'return confirm("¿Está seguro que desea eliminar esta entrada?")'
                                    ))!!}
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper"> {!! $rol->render() !!} </div>
                </div>
            </div>
        </div>
    </div>
@endsection
