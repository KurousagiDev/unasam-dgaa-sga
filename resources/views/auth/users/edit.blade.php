@extends('layout.principal')
@section('pagetitle', 'Modificar usuario - ' . $usuario->username)

{{--Cabecera--}}
@section('title')
    <h1 class="page-header text-overflow">Modificar usuario
        <small>{{$usuario->username}}</small>
    </h1>
@endsection

{{--Content--}}
@section('content')
    <div class="col-md-8">
        <div class="panel panel-bordered-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Usuarios</h3>
            </div>
            <div class="panel-body">
                <form action="{{route('user.update', $usuario)}}" method="POST">
                    {{csrf_field()}}
                    {{method_field('PATCH')}}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="username" class="control-label">Nombre de usuario: </label>
                                <input type="text" class="form-control" id="username" name="username"
                                       value="{{$usuario->username}}"
                                       placeholder="Username">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="nivel" class="control-label">Nivel</label>
                            <select class="form-control" id="role" name="role[]" multiple>
                                @foreach($roles as $role)
                                    <option value="{{$role->id}}" {{$usuario->roles->contains('id', $role->id)?'selected':''}}>{{$role->descripcion}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="NombreCompleto" class="control-label">NombreCompleto: </label>
                                <input type="text" class="form-control" id="NombreCompleto" name="NombreCompleto"
                                       placeholder="NombreCompleto" value="{{$usuario->NombreCompleto}}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="escuela" class="control-label">Escuelas:</label>
                            <label class="form-checkbox form-icon">
                                <input type="checkbox" id="escuelas">Marcar todas
                            </label>
                            <select class="form-control" id="escuela" name="escuela[]" multiple>
                                @foreach($escuelas as $escuela)
                                    <option value="{{$escuela->id}}" {{$usuario->escuelas->contains('id', $escuela->id)?'selected':''}}>{{$escuela->nombre}}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label for="departamento" class="control-label">Departamentos:</label>
                            <label class="form-checkbox form-icon">
                                <input type="checkbox" id="departamentos" value="{{old('remember')}}">Marcar todas
                            </label>
                            <select class="form-control" id="departamento" name="departamento[]" multiple>
                                @foreach($departamentos as $departamento)
                                    <option value="{{$departamento->id}}" {{$usuario->departamentos->contains('id', $departamento->id)?'selected':''}}>{{$departamento->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="puede_llenar_carga" class="control-label">Puede llenar carga</label>
                                <input type="hidden" class="form-control" id="puede_llenar_carga1"
                                       name="puede_llenar_carga" value="0">
                                <input type="checkbox" class="form-control" id="puede_llenar_carga"
                                       {{$usuario->puede_llenar_horarios?'checked':''}}
                                       name="puede_llenar_carga" value="1"
                                       class="labelauty" data-labelauty="No|Sí">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="puede_llenar_horarios" class="control-label">Puede llenar horarios</label>
                                <input type="hidden" class="form-control" id="puede_llenar_horarios1"
                                       name="puede_llenar_horarios" value="0">
                                <input type="checkbox" class="form-control" id="puede_llenar_horarios"
                                       {{$usuario->puede_llenar_horarios?'checked':''}}
                                       name="puede_llenar_horarios" value="1"
                                       class="labelauty" data-labelauty="No|Sí">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary btn-labeled fa fa-save">Guardar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/select2.min.js')}}"></script>
    <script>
        $('#escuela').select2();
        $("#escuelas").click(function () {
            if ($("#escuelas").is(':checked')) {
                $("#escuela > option").prop("selected", "selected");
                $("#escuela").trigger("change");
            } else {
                $("#escuela > option").removeAttr("selected");
                $("#escuela").trigger("change");
            }
        });
        $('#departamento').select2();
        $("#departamentos").click(function () {
            if ($("#departamentos").is(':checked')) {
                $("#departamento > option").prop("selected", "selected");
                $("#departamento").trigger("change");
            } else {
                $("#departamento > option").removeAttr("selected");
                $("#departamento").trigger("change");
            }
        });

        $('#role').select2();

    </script>
@endsection