@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Lugar
        <small>Modificar recurso: $lugar->Lugar</small>
    </h1>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <a href="{{ route('lugar.index') }}"
               class="btn btn-de-basic btn-labeled fa fa-arrow-left"
               type="button">
                Atrás
            </a>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="panel">
            <div class="panel-body">
                <div class="row">
                    {!! Form::model($lugar, [
                            'method' => 'PATCH',
                            'url' => ['/lugar', $lugar->Lugar],
                            'class' => 'form-horizontal'
                        ]) !!}

                                <div class="col-md-6">
                 <div class="form-group {{ $errors->has('Lugar') ? 'has-error' : ''}}">
                    {!! Form::label('Lugar', 'Lugar', ['class' => 'control-label']) !!}
                    {!! Form::text('Lugar', null, ['v-model'=> 'item.Lugar', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('Lugar', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('Descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('Descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('Descripcion', null, ['v-model'=> 'item.Descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('Descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('Activo') ? 'has-error' : ''}}">
                    {!! Form::label('Activo', 'Activo', ['class' => 'control-label']) !!}
                                <div class="radio">
                {!! Form::radio('Activo', '1', null ,['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_1']) !!} <label for="Activo_1">Sí</label>
                 {!! Form::radio('Activo', '0',null, ['v-model'=> 'item.Activo', 'class' => 'magic-radio', 'id' => 'Activo_0']) !!} <label for="Activo_0">No</label>
            </div>
                    {!! $errors->first('Activo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>


                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-3">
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
