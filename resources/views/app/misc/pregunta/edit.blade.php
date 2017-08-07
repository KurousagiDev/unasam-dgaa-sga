@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Modificar Pregunta
        <small>{{$preguntum->id}}</small>
    </h1>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-3">
            <a href="{{ route('pregunta.index') }}"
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
                    {!! Form::model($preguntum, [
                            'method' => 'PATCH',
                            'url' => ['/pregunta', $preguntum->id]
                        ]) !!}

                                <div class="col-md-6">
                 <div class="form-group {{ $errors->has('sondeo_id') ? 'has-error' : ''}}">
                    {!! Form::label('sondeo_id', 'Sondeo Id', ['class' => 'control-label']) !!}
                    {!! Form::number('sondeo_id', null, ['v-model'=> 'item.sondeo_id', 'class' => 'form-control', 'required' => 'required']) !!}
                    {!! $errors->first('sondeo_id', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('titulo') ? 'has-error' : ''}}">
                    {!! Form::label('titulo', 'Titulo', ['class' => 'control-label']) !!}
                    {!! Form::text('titulo', null, ['v-model'=> 'item.titulo', 'class' => 'form-control']) !!}
                    {!! $errors->first('titulo', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                    {!! Form::label('descripcion', 'Descripcion', ['class' => 'control-label']) !!}
                    {!! Form::text('descripcion', null, ['v-model'=> 'item.descripcion', 'class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('tipo') ? 'has-error' : ''}}">
                    {!! Form::label('tipo', 'Tipo', ['class' => 'control-label']) !!}
                    {!! Form::text('tipo', null, ['v-model'=> 'item.tipo', 'class' => 'form-control']) !!}
                    {!! $errors->first('tipo', '<p class="help-block">:message</p>') !!}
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
