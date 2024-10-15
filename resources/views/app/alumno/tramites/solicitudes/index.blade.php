@extends('layouts.nifty3.app')
@section('pagetitle', 'Registro de solicitudes')
@section('title')
    <h1 class="page-title mb-0 mt-2">Registro de solicitudes</h1>
    <p class="lead">
        {{ $escuela->nombre }}
    </p>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-2"></div>
        <div class="col-xs-12 col-sm-12 col-md-8">
            <div class="card card-bordered-primary">
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-xs-12 col">
                            <h3>FORMULARIOS ÚNICOS DE TRÁMITE DIGITAL REGISTRADOS</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                          <table class="table table-striped">
                              <thead>
                                  <tr>
                                      <th>Código</th>
                                      <th>Alumno</th>
                                      <th>Dirigido a</th>
                                      <th>Motivo</th>
                                      <th>Acciones</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($solicitudes as $solicitud)
                                  <tr>
                                    <td class="text-center">{{$solicitud->codigo}}</td>
                                    <td>{{$solicitud->nombre_completo}}</td>
                                    <td>{{$solicitud->dirigido_a}}</td>
                                    <td>{{$solicitud->motivo}}</td>
                                    <td class="text-center">
                                        <div class="btn-group">

                                        <a href="{{route('tramites.alumnos.solicitudes.show', $solicitud->id)}}" target="_blank" class="btn btn-primary btn-labeled"><i class="pli-letter-open"></i> Ver detalles</a>
                                        <button class="btn btn-info add-tooltip" data-toggle="tooltip" data-original-title="Marcar como atendido"><i class="pli-check-2"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                  @endforeach
                                  
                              </tbody>
                          </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')
    <script>
        $('#tramites_escuela_solicitudes').attr('class', 'active');
    </script>
@endsection
