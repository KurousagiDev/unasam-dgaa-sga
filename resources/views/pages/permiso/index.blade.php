@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Permisos</h1>
@endsection
@section('content')
    <div class="row">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Listado general - Permisos</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="form-group">
                        <a href="{{ url('/permiso/create') }}"
                           class="btn btn-primary btn-xs btn-labeled fa fa-plus" title="Nuevo formato permiso">
                            Agregar</a>
                    </div>
                </div>
                <div class="table">
                    <table class="table table-bordered table-striped table-hover table-condensed">
                        <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Nombre</th>
                            <th>Descripcion</th>
                            <th>Permitido por defecto</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{-- */$x=0;/* --}}
                        @foreach($permisos as $item)
                            {{-- */$x++;/* --}}
                            <tr>
                                <td>{{ $x }}</td>
                                <td>{{ $item->nombre }}</td>
                                <td>{{ $item->descripcion }}</td>
                                <td>{{ $item->permitido?'Sí':'No' }}</td>
                                <td>
                                    <a href="{{ url('/permiso/' . $item->id) }}"
                                       class="btn btn-success btn-xs btn-icon fa fa-search" title="Ver formato%"></a>
                                    <a href="{{ url('/permiso/' . $item->id . '/edit') }}"
                                       class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar formato"></a>
                                    {!! Form::open([
                                        'method'=>'DELETE',
                                        'url' => ['/permiso', $item->id],
                                        'style' => 'display:inline'
                                    ]) !!}
                                    {!! Form::button('', array(
                                            'type' => 'submit',
                                            'class' => 'btn btn-danger btn-xs btn-icon fa fa-trash',
                                            'title' => 'Eliminar formato',
                                            'onclick'=>'return confirm("¿Está seguro que desea eliminar esta entrada?")'
                                    ))!!}
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper"> {!! $permisos->render() !!} </div>
                </div>
            </div>
        </div>
    </div>
@endsection
