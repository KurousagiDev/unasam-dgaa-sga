@extends('layout.principal')
{{-- Titulo --}}
@section('title')
    <h2 class="page-header text-overflow">ENCUESTA DE OPINION ACERCA DEL SERVICIO DE GESTIÓN</h2>
@endsection
{{-- Contenido --}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <form action="{{ route('evaluaciones.opinionsga.alumnos.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row mar-btm mar-top">
                            <div class="col-md-2"></div>
                            <div class="col-md-8 text-center">
                                <p class="text-thin text-lg">
                                    ENCUESTA DE OPINION ACERCA DEL SERVICIO DE GESTIÓN INSTITUCIONAL EN GESTIÓN ACADÉMICA,
                                    ADMINISTRATIVA Y DE SEGURIDAD DE LA INFORMACIÓN Y COMUNICACIÓN EN LA UNASAM
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>1. Datos generales</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_nacimiento" class="control-label">Fecha de nacimiento: <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                        required value="{{ Carbon::parse(user()->FechaNacimiento)->format('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>2. ¿Con qué frecuencia usas de la UNASAM durante el ciclo académico y actividades previas
                                    (pre matricula y matricula)?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select class="form-control" name="6_frecuencia" required id="6_frecuencia">
                                        <option value="diario" {{ $opinion['6_frecuencia'] == 'diario' ? 'selected' : '' }}>
                                            Diario</option>
                                        <option value="semanal" {{ $opinion['6_frecuencia'] == 'semanal' ? 'selected' : '' }}>
                                            Semanal</option>
                                        <option value="mensual" {{ $opinion['6_frecuencia'] == 'mensual' ? 'selected' : '' }}>
                                            Mensual</option>
                                        <option value="raramente" {{ $opinion['6_frecuencia'] == 'raramente' ? 'selected' : '' }}>
                                            Raramente</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>3. ¿Qué tan accesible y adecuado son los siguientes aspectos o servicios de los sistemas
                                    de gestión administrativa y académica que brinda la UNASAM?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th class="text-center" style="width: 105px">Muy bueno</th>
                                            <th class="text-center" style="width: 105px">Bueno</th>
                                            <th class="text-center" style="width: 105px">Regular</th>
                                            <th class="text-center" style="width: 105px">Malo</th>
                                            <th class="text-center" style="width: 105px">Muy malo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                El sistema académico durante las clases y actividades previas (matricula y
                                                prematricula)
                                                responde de manera rápida cuando lo usas.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="6_2_a" value="muy_bueno" required
                                                        {{ $opinion['6_2_a'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="6_2_a" value="bueno" required
                                                        {{ $opinion['6_2_a'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="6_2_a" value="regular" required
                                                        {{ $opinion['6_2_a'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="6_2_a" value="malo" required
                                                        {{ $opinion['6_2_a'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="6_2_a" value="muy_malo" required
                                                        {{ $opinion['6_2_a'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Integración del sistema académica con otros sistemas universitarios
                                                (biblioteca, servicios administrativos, etc.).
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="6_2_b" value="muy_bueno" required
                                                        {{ $opinion['6_2_b'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="6_2_b" value="bueno" required
                                                        {{ $opinion['6_2_b'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="6_2_b" value="regular" required
                                                        {{ $opinion['6_2_b'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="6_2_b" value="malo" required
                                                        {{ $opinion['6_2_b'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="6_2_b" value="muy_malo" required
                                                        {{ $opinion['6_2_b'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Es comprensible y útil las actualizaciones y cambios en el sistema
                                                académico.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="6_2_c" value="muy_bueno" required
                                                        {{ $opinion['6_2_c'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="6_2_c" value="bueno" required
                                                        {{ $opinion['6_2_c'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="6_2_c" value="regular" required
                                                        {{ $opinion['6_2_c'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="6_2_c" value="malo" required
                                                        {{ $opinion['6_2_c'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="6_2_c" value="muy_malo" required
                                                        {{ $opinion['6_2_c'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Disponibilidad del sistema información académica para realizar trabajo
                                                (personas, hardware, software y datos e información).
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="6_2_d" value="muy_bueno" required
                                                        {{ $opinion['6_2_d'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="6_2_d" value="bueno" required
                                                        {{ $opinion['6_2_d'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="6_2_d" value="regular" required
                                                        {{ $opinion['6_2_d'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="6_2_d" value="malo" required
                                                        {{ $opinion['6_2_d'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="6_2_d" value="muy_malo" required
                                                        {{ $opinion['6_2_d'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Acceso a los resultados de encuestas y evaluaciones docente.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="6_2_e" value="muy_bueno" required
                                                        {{ $opinion['6_2_e'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="6_2_e" value="bueno" required
                                                        {{ $opinion['6_2_e'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="6_2_e" value="regular" required
                                                        {{ $opinion['6_2_e'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="6_2_e" value="malo" required
                                                        {{ $opinion['6_2_e'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="6_2_e" value="muy_malo" required
                                                        {{ $opinion['6_2_e'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                3.2 Herramientas Tecnológicas
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th class="text-center" style="width: 105px">Muy bueno</th>
                                            <th class="text-center" style="width: 105px">Bueno</th>
                                            <th class="text-center" style="width: 105px">Regular</th>
                                            <th class="text-center" style="width: 105px">Malo</th>
                                            <th class="text-center" style="width: 105px">Muy malo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                Servicio de Wifi.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_a" value="muy_bueno" required
                                                        {{ $opinion['7_a'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_a" value="bueno" required
                                                        {{ $opinion['7_a'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_a" value="regular" required
                                                        {{ $opinion['7_a'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_a" value="malo" required
                                                        {{ $opinion['7_a'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_a" value="muy_malo" required
                                                        {{ $opinion['7_a'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Cobertura y velocidad de la red de internet.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_b" value="muy_bueno" required
                                                        {{ $opinion['7_b'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_b" value="bueno" required
                                                        {{ $opinion['7_b'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_b" value="regular" required
                                                        {{ $opinion['7_b'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_b" value="malo" required
                                                        {{ $opinion['7_b'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_b" value="muy_malo" required
                                                        {{ $opinion['7_b'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Programas de computación para las actividades académicas de la carrera
                                                profesional.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_c" value="muy_bueno" required
                                                        {{ $opinion['7_c'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_c" value="bueno" required
                                                        {{ $opinion['7_c'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_c" value="regular" required
                                                        {{ $opinion['7_c'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_c" value="malo" required
                                                        {{ $opinion['7_c'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_c" value="muy_malo" required
                                                        {{ $opinion['7_c'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Softwares para las actividades de investigación.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_d" value="muy_bueno" required
                                                        {{ $opinion['7_d'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_d" value="bueno" required
                                                        {{ $opinion['7_d'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_d" value="regular" required
                                                        {{ $opinion['7_d'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_d" value="malo" required
                                                        {{ $opinion['7_d'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_d" value="muy_malo" required
                                                        {{ $opinion['7_d'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Software especializado para la carrera profesional.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_e" value="muy_bueno" required
                                                        {{ $opinion['7_e'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_e" value="bueno" required
                                                        {{ $opinion['7_e'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_e" value="regular" required
                                                        {{ $opinion['7_e'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_e" value="malo" required
                                                        {{ $opinion['7_e'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_e" value="muy_malo" required
                                                        {{ $opinion['7_e'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Capacitación actualizada de los programas informáticos de su especialidad.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_f" value="muy_bueno" required
                                                        {{ $opinion['7_f'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_f" value="bueno" required
                                                        {{ $opinion['7_f'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_f" value="regular" required
                                                        {{ $opinion['7_f'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_f" value="malo" required
                                                        {{ $opinion['7_f'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_f" value="muy_malo" required
                                                        {{ $opinion['7_f'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Asistencia técnica para uso de los programas informáticos de su
                                                especialidad.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_g" value="muy_bueno" required
                                                        {{ $opinion['7_g'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_g" value="bueno" required
                                                        {{ $opinion['7_g'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_g" value="regular" required
                                                        {{ $opinion['7_g'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_g" value="malo" required
                                                        {{ $opinion['7_g'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_g" value="muy_malo" required
                                                        {{ $opinion['7_g'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-bordered-primary btn-hover-primary pull-right">
                                    <i class="ti-save"></i> Guardar mis datos
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
{{-- Custom Imports --}}
@section('css')
    <style>
        td,
        th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty+label {
            display: block !important;
        }
    </style>
@endsection
@section('js')
@endsection
