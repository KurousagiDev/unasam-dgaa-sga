@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Roles</h1>
@endsection
@section('content')
    <div class="row">
        <div class="panel">
            <div class="panel-heading">
                <h3 class="panel-title">Modificar - Rol - {{ $rol->codigo }}</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    {!! Form::model($rol, [
                            'method' => 'PATCH',
                            'url' => ['/rol', $rol->id],
                            'class' => 'form-horizontal'
                        ]) !!}
                    <div class="form-group {{ $errors->has('codigo') ? 'has-error' : ''}}">

                        <div class="col-sm-2">
                            {!! Form::label('codigo', 'Código', ['class' => 'control-label']) !!}
                            {!! Form::text('codigo', null, ['class' => 'form-control']) !!}
                            {!! $errors->first('codigo', '<p class="help-block">:message</p>') !!}
                        </div>
                    </div>
                    <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                        <div class="col-sm-4">
                            {!! Form::label('descripcion', 'Descripción', ['class' => 'control-label']) !!}
                            {!! Form::text('descripcion', null, ['class' => 'form-control']) !!}
                            {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="col-sm-2">
                            {!! Form::submit('Guardar cambios', ['class' => 'btn btn-primary form-control']) !!}
                        </div>
                    </div>
                    {!! Form::close() !!}

                    @if ($errors->any())
                        <ul class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
