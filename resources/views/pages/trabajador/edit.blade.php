@extends('layout.principal')
@section('pagetitle', 'Perfil - ' . $trabajador->NombreCompleto)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">{{$trabajador->NombreCompleto}} - Modificación de datos</h1>
@endsection
@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-4">
        <div class="panel panel-primary panel-bordered-primary" id="app_datos">
            <div class="panel-heading">
                <h3 class="panel-title">Cambio de datos</h3>
            </div>
            <div class="panel-body">
                <form action="{{route('trabajador.update', $trabajador)}}" method="POST" complete="Completado">
                    {{method_field('PATCH')}}
                    {{csrf_field()}}
                    <input type="hidden" id="trabajador" value="{{$trabajador}}">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.Dni}">
                                <label for="dni" class="control-label">Dni</label>
                                <input type="text" class="form-control" id="dni" v-model="trabajador.Dni"
                                       placeholder="Dni" name="Dni"
                                       required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.FechaNacimiento}">
                                <label for="FechaNacimiento" class="control-label">Fecha de nacimiento</label>
                                <input type="date" class="form-control" id="FechaNacimiento2"
                                        {{--}}v-model="trabajador.FechaNacimiento"--}}
                                       required name="FechaNacimiento"
                                       value="{{$trabajador->FechaNacimiento}}"
                                       placeholder="Fecha de nacimiento">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.Telefono}">
                                <label for="Telefono" class="control-label">Telefono</label>
                                <input type="text" class="form-control" name="Telefono" v-model="trabajador.Telefono"
                                       placeholder="Telefono">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.Celular}">
                                <label for="Celular" class="control-label">Celular</label>
                                <input type="text" class="form-control" name="Celular" v-model="trabajador.Celular"
                                       placeholder="Celular">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.Direccion}">
                                <label for="Direccion" class="control-label">Dirección</label>
                                <input type="text" class="form-control" name="Direccion" v-model="trabajador.Direccion"
                                       placeholder="Dirección">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.Email}">
                                <label for="Email" class="control-label">Email</label>
                                <input type="email" class="form-control" name="Email" v-model="trabajador.Email"
                                       placeholder="Email">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="Grado" class="control-label">Grado</label>
                            <select class="form-control" id="Grado" name="Grado" v-model="trabajador.Grado">
                                <option value="B" {{$trabajador->Grado=='B'?'selected':''}}>Bachiller</option>
                                <option value="M" {{$trabajador->Grado=='M'?'selected':''}}>Master</option>
                                <option value="D" {{$trabajador->Grado=='D'?'selected':''}}>Doctorado</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" :class="{'has-error': !trabajador.FechaIngreso}">
                                <label for="FechaNacimiento" class="control-label">Fecha de ingreso a la UNASAM</label>
                                <input type="date" class="form-control" id="FechaNacimiento2"
                                        {{--}}v-model="trabajador.FechaNacimiento"--}}
                                       required name="FechaIngreso"
                                       value="{{$trabajador->FechaIngreso}}">
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="form-group">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-hover-primary btn-default btn-labeled fa fa-save">
                                    Guardar
                                </button>
                            </div>

                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="panel panel-primary panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Cambio de password</h3>
            </div>
            <div class="panel-body">
                <form action="{{route('trabajador.update', $trabajador)}}" method="POST" v-ajax complete="Completado">
                    {{method_field('PATCH')}}
                    <div class="form-group has-feedback"
                         :class="{'has-success': validPassword }">
                        <label for="password" class="control-label">Nuevo password</label>
                        <input type="password" class="form-control" id="password" v-model="password"
                               placeholder="Password">
                        <span class="fa fa-lg form-control-feedback" :class="validPassword?'fa-check':'fa-lock'"></span>
                        <small class="help-block" v-if="password.length < 4">El password es muy corto</small>
                    </div>
                    <div class="form-group has-feedback"
                         :class="{'has-success': validPassword }">
                        <label for="password_confirmation" class="control-label">Confirmar password:</label>
                        <input type="password" class="form-control" id="password_confirmation"
                               v-model="password_confirmation" placeholder="Confirmacion de password">
                        <span class="fa  fa-lg form-control-feedback"
                              :class="validPassword?'fa-check':'fa-archive'"></span>
                        <small class="help-block" v-if="!validPassword">Los password no concuerdan</small>
                    </div>
                    <hr>
                    <div class="form-group" :class="{'has-error': !currentPassword}">
                        <label for="currentPassword" class="control-label">Password actual</label>
                        <input type="password" class="form-control" id="currentPassword" v-model="currentPassword"
                               placeholder="Password actual">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-hover-primary btn-default btn-labeled fa fa-save">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'warning', 'icon' => 'fa-file',
                 'text' => 'Legajo docente', 'a' => route('trabajador.docente.index', $trabajador)])
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'info', 'icon' => 'fa-book',
                 'text' => 'Subir silabos', 'a' => route('trabajador.silabo.create', $trabajador)])
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'primary', 'icon' => 'fa-subscript',
                     'text' => 'Registro de fórmulas', 'a' => route('trabajador.formula.create', $trabajador)])
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'mint', 'icon' => 'fa-sort-numeric-desc',
                     'text' => 'Ingreso de notas', 'a' => route('trabajador.nota.index', $trabajador)])
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'danger', 'icon' => 'fa-list',
                    'text' => 'Encuesta', 'a' => route('trabajador.encuesta.index', [$trabajador, config('settings')->semestre])])
        @include('home.widgets._widget_mainlink_small', ['size' => 12, 'bg' => 'purple', 'icon' => 'fa-table',
                    'text' => 'Precarga 2017-1', 'a' => route('trabajador.precarga.show', [$trabajador, '2017-1'])])

    </div>

@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/bootstrap-datepicker.css')}}">
@endsection
@section('js')
    <script src="{{asset('js//plugins/bootstrap-datepicker.js')}}"></script>
    <script src="{{elixir('js/trabajador.js')}}"></script>
@endsection