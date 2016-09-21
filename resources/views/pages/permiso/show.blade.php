@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Ver permiso</h1>
@endsection
@section('content')
    <div class="row">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Permiso - {{ $permiso->nombre }}</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="form-group">
                        <a href="{{ url('/permiso') }}"
                           class="btn btn-primary btn-xs btn-labeled fa fa-table" title="Lista de permisos">
                            Ver permisos</a>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <a href="{{ url('permiso/' . $permiso->id . '/edit') }}"
                           class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                        {!! Form::open([
                            'method'=>'DELETE',
                            'url' => ['permiso', $permiso->id],
                            'style' => 'display:inline'
                        ]) !!}
                        {!! Form::button('', array(
                                'type' => 'submit',
                                'class' => 'btn btn-danger btn-xs btn-icon fa fa-trash',
                                'title' => 'Eliminar',
                                'onclick'=>'return confirm("¿Seguro que desea eliminar este elemento?")'
                        ))!!}
                        {!! Form::close() !!}
                    </div>
                </div>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <tbody>
                            <tr>
                                <th width="30%">ID</th>
                                <td>{{ $permiso->id }}</td>
                            </tr>
                            <tr>
                                <th> Nombre</th>
                                <td> {{ $permiso->nombre }} </td>
                            </tr>
                            <tr>
                                <th> Descripcion</th>
                                <td> {{ $permiso->descripcion }} </td>
                            </tr>
                            <tr>
                                <th> Permitido</th>
                                <td> {{ $permiso->permitido?'Sí':'No' }} </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
