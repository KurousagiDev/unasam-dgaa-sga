@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Respuesta</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Formato Respuesta  - Número {{ $respuesta->id }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group">
                        <a href="{{ url('respuesta/' . $respuesta->id . '/edit') }}" class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                                {!! Form::open([
                                    'method'=>'DELETE',
                                    'url' => ['respuesta', $respuesta->id],
                                    'style' => 'display:inline'
                                ]) !!}
                                    {!! Form::button('', array(
                                            'type' => 'submit',
                                            'class' => 'btn btn-danger btn-xs btn-icon fa fa-trash',
                                            'title' => 'Eliminar',
                                            'onclick'=>'return confirm("¿Seguro que desea eliminar este elemento?")'
                                    ));!!}
                                {!! Form::close() !!}
                        </div>
                    </div>
                    <div class="row">
                          <div class="table-responsive">
                                  <table class="table table-bordered table-striped table-hover">
                                      <tbody>
                                          <tr>
                                              <th width="30%">ID</th><td>{{ $respuesta->id }}</td>
                                          </tr>
                                          <tr><th> Alumno Id </th><td> {{ $respuesta->alumno_id }} </td></tr><tr><th> Pregunta Id </th><td> {{ $respuesta->pregunta_id }} </td></tr><tr><th> Semestre </th><td> {{ $respuesta->semestre }} </td></tr><tr><th> Respuesta </th><td> {{ $respuesta->respuesta }} </td></tr>
                                      </tbody>
                                  </table>
                           </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
