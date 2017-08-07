@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Sondeo</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Formato Sondeo  - Número {{ $sondeo->id }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group">
                        <a href="{{ url('sondeo/' . $sondeo->id . '/edit') }}" class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                                {!! Form::open([
                                    'method'=>'DELETE',
                                    'url' => ['sondeo', $sondeo->id],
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
                                              <th width="30%">ID</th><td>{{ $sondeo->id }}</td>
                                          </tr>
                                          <tr><th> Id </th><td> {{ $sondeo->id }} </td></tr><tr><th> Alumno Id </th><td> {{ $sondeo->alumno_id }} </td></tr><tr><th> Semestre </th><td> {{ $sondeo->semestre }} </td></tr><tr><th> Codigo </th><td> {{ $sondeo->codigo }} </td></tr><tr><th> Nombre </th><td> {{ $sondeo->nombre }} </td></tr>
                                      </tbody>
                                  </table>
                           </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
