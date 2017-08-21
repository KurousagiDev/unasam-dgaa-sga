@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Pregunta</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Formato Preguntum  - Número {{ $preguntum->id }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group">
                        <a href="{{ url('pregunta/' . $preguntum->id . '/edit') }}" class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                                {!! Form::open([
                                    'method'=>'DELETE',
                                    'url' => ['pregunta', $preguntum->id],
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
                                              <th width="30%">ID</th><td>{{ $preguntum->id }}</td>
                                          </tr>
                                          <tr><th> Sondeo Id </th><td> {{ $preguntum->sondeo_id }} </td></tr><tr><th> Titulo </th><td> {{ $preguntum->titulo }} </td></tr><tr><th> Descripcion </th><td> {{ $preguntum->descripcion }} </td></tr><tr><th> Tipo </th><td> {{ $preguntum->tipo }} </td></tr>
                                      </tbody>
                                  </table>
                           </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
