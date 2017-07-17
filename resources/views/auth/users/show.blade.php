@extends('layout.principal')
@section('content')
    <div class="fixed-fluid" id="app" data-target="#app">
        <div class="fluid">
            <div class="col-md-3">
                <div class="panel">
                    <div class="panel-body text-center">
                        <img alt="Profile Picture" class="img-md img-circle mar-btm" src="img/profile-photos/1.png">

                        <p class="text-lg text-semibold mar-no text-main">{{$usuario->NombreCompleto}}</p>

                        <p class="text-muted">{{$usuario->email}}</p>

                        <p class="text-sm">

                        </p>
                        <button class="btn btn-primary mar-ver"><i class="ti-pencil icon-fw"></i>Modificar</button>
                        <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$usuario->escuelas()->count()}}</span>

                                <p class="text-muted mar-no">Escuelas</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$usuario->departamentos()->count()}}</span>

                                <p class="text-muted mar-no">Departamentos</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">{{$usuario->roles()->count()}}</span>

                                <p class="text-muted mar-no">Roles</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="fluid">
            @if($usuario->escuelas)
                <div class="col-md-3">
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                Escuelas
                            </h3>
                        </div>
                        <div>
                            <div class="nano" style="min-height:300px">
                                <div class="nano-content">
                                    <div class="list-group bg-trans">
                                        @foreach($usuario->escuelas as $escuela)
                                            <a target="_blank" href="{{route('escuela.show', $escuela->id)}}"
                                               class="list-group-item">
                                                <div class="media-left pos-rel">
                                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-success">
                                                        <i class="ti-file"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body">
                                                    <p class="mar-no">{{$escuela->nombre}}</p>
                                                    <small class="text-muted">{{$escuela->facultad->nombre}}</small>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!--Widget footer-->
                            <div class="panel-footer">
                                <a href="{{'#'/*route('user.escuela.index')*/}}"
                                   class="btn-link text-dark box-block">
                                    <i class="fa fa-angle-right fa-lg pull-right"></i>Ver todas las escuelas
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">Resumen de matrículas</h3>
                        </div>
                        <div class="panel-body">
                            <p>Número de alumnos matriculados por número de alumnos sin pago en las escuelas
                                profesionales</p>
                        </div>
                        <div class="nano" style="min-height: 290px">
                            <div class="nano-content">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Escuela</th>
                                        <th>Alumnos</th>
                                        <th>Validados</th>
                                        <th>Sin pago</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($usuario->escuelas->sortBy('nombre') as $escuela)
                                        <tr>
                                            <td>{{$escuela->nombre}}</td>
                                            <td>{{$escuela->numero_alumnos($semestre)}}</td>
                                            <td>{{$escuela->numero_alumnos_validados($semestre, true)}}</td>
                                            <td>{{$escuela->numero_alumnos_validados($semestre, false)}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="fluid">
            @if($usuario->departamentos)
                <div class="col-md-3">
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                Departamentos académicos
                            </h3>
                        </div>
                        <div>
                            <div class="nano" style="min-height:300px">
                                <div class="nano-content">
                                    <div class="list-group bg-trans">
                                        @foreach($usuario->departamentos as $departamento)
                                            <a target="_blank"
                                               href="{{route('departamento.show', $departamento->id)}}"
                                               class="list-group-item">
                                                <div class="media-left pos-rel">
                                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-danger">
                                                        <i class="ti-file"></i>
                                                    </div>
                                                </div>
                                                <div class="media-body">
                                                    <p class="mar-no">{{$departamento->nombre}}</p>
                                                    <small class="text-muted">{{$departamento->facultad->nombre}}</small>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!--Widget footer-->
                            <div class="panel-footer">
                                <a href="{{'#'/*route('user.escuela.index')*/}}"
                                   class="btn-link text-dark box-block">
                                    <i class="fa fa-angle-right fa-lg pull-right"></i>Ver todos los
                                    departamentos
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
