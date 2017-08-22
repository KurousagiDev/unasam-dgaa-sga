@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Modificar Respuesta
        <small>{{$respuesta->id}}</small>
    </h1>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <a href="{{ route('respuesta.index') }}"
               class="btn btn-info-basic btn-labeled fa fa-arrow-left"
               type="button">
                Atrás
            </a>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="panel col-md-offset-1 col-md-10  panel-bordered-primary">
            <div class="panel-body">
                <div class="row">
                    {!! Form::model($respuesta, [
                            'method' => 'PATCH',
                            'url' => ['/respuesta', $respuesta->id]
                        ]) !!}

                                <div class="col-md-6">
                 <div class="form-group {{ $errors->has('alumno_id') ? 'has-error' : ''}}">
                    {!! Form::label('alumno_id', 'Alumno Id', ['class' => 'control-label']) !!}
                    {!! Form::text('alumno_id', null, ['v-model'=> 'item.alumno_id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('alumno_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('pregunta_id') ? 'has-error' : ''}}">
                    {!! Form::label('pregunta_id', 'Pregunta Id', ['class' => 'control-label']) !!}
                    {!! Form::number('pregunta_id', null, ['v-model'=> 'item.pregunta_id', 'class' => 'form-control']) !!}
                    {!! $errors->first('pregunta_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('semestre') ? 'has-error' : ''}}">
                    {!! Form::label('semestre', 'Semestre', ['class' => 'control-label']) !!}
                    {!! Form::text('semestre', null, ['v-model'=> 'item.semestre', 'class' => 'form-control']) !!}
                    {!! $errors->first('semestre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('respuesta') ? 'has-error' : ''}}">
                    {!! Form::label('respuesta', 'Respuesta', ['class' => 'control-label']) !!}
                    {!! Form::number('respuesta', null, ['v-model'=> 'item.respuesta', 'class' => 'form-control']) !!}
                    {!! $errors->first('respuesta', '<p class="help-block">:message</p>') !!}
                </div>
            </div>


                    <div class="form-group">
                        <div class="col-md-4">
                            {!! Form::button('Guardar cambios', ['type' => 'submit', 'class' => 'btn btn-primary btn-labeled fa fa-save form-control']) !!}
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
