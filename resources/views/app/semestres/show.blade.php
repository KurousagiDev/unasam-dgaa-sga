@extends('layout.main')
@section('title')
    <h1 class="page-header text-overflow">Formato de licenciamiento Semestres</h1>
@endsection
@section('content')
        <div class="row">
            <div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">Formato semestre  - Número {{ $semestre->Semestre }}</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="form-group">
                        <a href="{{ url('semestres/' . $semestre->Semestre . '/edit') }}" class="btn btn-primary btn-xs btn-icon fa fa-edit" title="Modificar"></a>
                                {!! Form::open([
                                    'method'=>'DELETE',
                                    'url' => ['semestres', $semestre->Semestre],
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
                                              <th width="30%">ID</th><td>{{ $semestre->Semestre }}</td>
                                          </tr>
                                          <tr><th> Semestre </th><td> {{ $semestre->Semestre }} </td></tr><tr><th> Descripcion </th><td> {{ $semestre->Descripcion }} </td></tr><tr><th> Activo </th><td> {{ $semestre->Activo }} </td></tr>
                                      </tbody>
                                  </table>
                           </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
