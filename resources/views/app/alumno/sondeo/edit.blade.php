@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Modificar Sondeo
        <small>{{$sondeo->id}}</small>
    </h1>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <a href="{{ route('sondeo.index') }}"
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
                    {!! Form::model($sondeo, [
                            'method' => 'PATCH',
                            'url' => ['/sondeo', $sondeo->id]
                        ]) !!}

                                <div class="col-md-6">
                 <div class="form-group {{ $errors->has('id') ? 'has-error' : ''}}">
                    {!! Form::label('id', 'Id', ['class' => 'control-label']) !!}
                    {!! Form::number('id', null, ['v-model'=> 'item.id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('alumno_id') ? 'has-error' : ''}}">
                    {!! Form::label('alumno_id', 'Alumno Id', ['class' => 'control-label']) !!}
                    {!! Form::text('alumno_id', null, ['v-model'=> 'item.alumno_id', 'class' => 'form-control']) !!}
                    {!! $errors->first('alumno_id', '<p class="help-block">:message</p>') !!}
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
                 <div class="form-group {{ $errors->has('codigo') ? 'has-error' : ''}}">
                    {!! Form::label('codigo', 'Codigo', ['class' => 'control-label']) !!}
                    {!! Form::text('codigo', null, ['v-model'=> 'item.codigo', 'class' => 'form-control']) !!}
                    {!! $errors->first('codigo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('nombre') ? 'has-error' : ''}}">
                    {!! Form::label('nombre', 'Nombre', ['class' => 'control-label']) !!}
                    {!! Form::text('nombre', null, ['v-model'=> 'item.nombre', 'class' => 'form-control']) !!}
                    {!! $errors->first('nombre', '<p class="help-block">:message</p>') !!}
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
