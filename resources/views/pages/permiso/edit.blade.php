@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Permiso</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Modificar - Formato permiso  - Número {{ $permiso->id }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                          {!! Form::model($permiso, [
                                  'method' => 'PATCH',
                                  'url' => ['/permiso', $permiso->id],
                                  'class' => 'form-horizontal'
                              ]) !!}

                                          <div class="form-group {{ $errors->has('nombre') ? 'has-error' : ''}}">
                {!! Form::label('nombre', 'Nombre', ['class' => 'col-sm-3 control-label']) !!}
                <div class="col-sm-6">
                    {!! Form::text('nombre', null, ['class' => 'form-control']) !!}
                    {!! $errors->first('nombre', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                {!! Form::label('descripcion', 'Descripcion', ['class' => 'col-sm-3 control-label']) !!}
                <div class="col-sm-6">
                    {!! Form::text('descripcion', null, ['class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>
            <div class="form-group {{ $errors->has('permitido') ? 'has-error' : ''}}">
                {!! Form::label('permitido', 'Permitido', ['class' => 'col-sm-3 control-label']) !!}
                <div class="col-sm-6">
                                <div class="checkbox">
                <label>{!! Form::radio('permitido', '1') !!} Sí</label>
            </div>
            <div class="checkbox">
                <label>{!! Form::radio('permitido', '0', true) !!} No</label>
            </div>
                    {!! $errors->first('permitido', '<p class="help-block">:message</p>') !!}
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
