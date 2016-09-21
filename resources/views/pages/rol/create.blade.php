@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Rol</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Nueva entrada - Formato Rol</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                           {!! Form::open(['url' => '/rol', 'class' => 'form-horizontal']) !!}
                                       <div class="form-group {{ $errors->has('descripcion') ? 'has-error' : ''}}">
                {!! Form::label('descripcion', 'Descripcion', ['class' => 'col-sm-3 control-label']) !!}
                <div class="col-sm-6">
                    {!! Form::text('descripcion', null, ['class' => 'form-control']) !!}
                    {!! $errors->first('descripcion', '<p class="help-block">:message</p>') !!}
                </div>
            </div>


                           <div class="form-group">
                               <div class="col-sm-offset-3 col-sm-3">
                                   {!! Form::submit('Guardar', ['class' => 'btn btn-primary form-control']) !!}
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
