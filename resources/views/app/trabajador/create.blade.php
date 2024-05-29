@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Agregar nuevo docente</h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('trabajador.store') }}" method="post">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ApellidoPaterno" class="control-label">Apellido paterno</label>
                                    <input type="text" class="form-control" id="ApellidoPaterno" name="ApellidoPaterno"
                                           v-model="ApellidoPaterno" placeholder="Apellido paterno" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ApellidoMaterno" class="control-label">Apellido materno</label>
                                    <input type="text" class="form-control" id="ApellidoMaterno" name="ApellidoMaterno"
                                           v-model="ApellidoMaterno" placeholder="Apellido materno" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Nombre" class="control-label">Nombres</label>
                                    <input type="text" class="form-control" id="Nombre" name="Nombre" v-model="Nombre"
                                           placeholder="Nombre" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="DepartamentoAcademico" class="control-label">DepartamentoAcademico</label>
                                    <select class="form-control" id="DepartamentoAcademico" name="DepartamentoAcademico" required>
                                        @foreach ($departamentos as $d)
                                            <option value="{{ $d->id }}" {{$d->id == $departamento?'selected':''}}>{{ $d->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Trabajador" class="control-label">Código</label>
                                    <input type="text" class="form-control" id="Trabajador" name="Trabajador" required
                                           minlength="6" maxlength="6" placeholder="Código">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dni" class="control-label">Dni</label>
                                    <input type="number" class="form-control" id="dni" min="00000000" max="99999999"
                                           placeholder="Dni" name="Dni" required value="12345678">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="FechaNacimiento" class="control-label">Fecha de nacimiento</label>
                                    <input type="date" class="form-control" id="FechaNacimiento"
                                           style="line-height: 1" value="1990-01-01"
                                           required name="FechaNacimiento">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Telefono" class="control-label">Telefono</label>
                                    <input type="text" class="form-control" name="Telefono"
                                           placeholder="Telefono">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Celular" class="control-label">Celular</label>
                                    <input type="text" class="form-control" name="Celular"
                                           placeholder="Celular">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Direccion" class="control-label">Dirección</label>
                                    <input type="text" class="form-control" name="Direccion" required value="-"
                                           placeholder="Dirección">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Email" class="control-label">Email</label>
                                    <input type="email" class="form-control" name="Email" required value="ejemplo@gmailx.com"
                                           placeholder="Email">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="Grado" class="control-label">Grado</label>
                                <select class="form-control" id="Grado" name="Grado" required>
                                    <option value="B" selected>Bachiller</option>
                                    <option value="M">Master</option>
                                    <option value="D">Doctorado</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="FechaNacimiento" class="control-label">Fecha de ingreso a la
                                        UNASAM</label>
                                    <input type="date" class="form-control" id="FechaNacimiento2"
                                           style="line-height: 1" value="2024-01-01"
                                           required name="FechaIngreso">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="password" class="control-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password"
                                               v-model="password" placeholder="Password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="password_confirmation" class="control-label">Confirmar
                                            password</label>
                                        <input type="password" class="form-control" id="password_confirmation"
                                               name="password_confirmation" placeholder="Password">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">&nbsp;</label><br>
                                    <button type="submit" class="btn btn-primary btn-labeled fa fa-save  pull-right">
                                        Guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection
@section('js')
    <script>
        $("#trabajador_create").addClass('active');

        $(document).ready(function() {
            $(function() {
                var dtToday = new Date();

                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate();
                var year = dtToday.getFullYear();

                if (month < 10)
                    month = '0' + month.toString();
                if (day < 10)
                    day = '0' + day.toString();

                var maxDate = year + '-' + month + '-' + day;
                $('#FechaNacimiento2').attr('max', maxDate);
                $('#FechaNacimiento').attr('max', maxDate);
            });
        });
    </script>
@endsection
