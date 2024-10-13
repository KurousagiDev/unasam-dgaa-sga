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
                <form action="{{ route('evaluaciones.opinionsga.docentes.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="panel-body" id="panel" data-target="#panel">
                        <div class="row mar-btm mar-top">
                            <div class="col-md-2"></div>
                            <div class="col-md-8 text-center">
                                <p class="text-thin text-lg">
                                    ENCUESTA DE OPINION ACERCA DEL SERVICIO DE GESTIÓN INSTITUCIONAL EN GESTIÓN ACADÉMICA, ADMINISTRATIVA Y DE SEGURIDAD DE LA INFORMACIÓN Y COMUNICACIÓN EN LA UNASAM
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>1. ¿Cuántos años ha trabajado en la UNASAM?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select class="form-control" name="6_anios" required id="6_anios">
                                        <option value="menos_de_uno"
                                            {{ $opinion['6_anios'] == 'menos_de_uno' ? 'selected' : '' }}>
                                            Menos de un año</option>
                                        <option value="de_uno_a_tres"
                                            {{ $opinion['6_anios'] == 'de_uno_a_tres' ? 'selected' : '' }}>
                                            De uno a tres años</option>
                                        <option value="de_cuatro_a_seis"
                                            {{ $opinion['6_anios'] == 'de_cuatro_a_seis' ? 'selected' : '' }}>
                                            De cuatro a seis años</option>
                                        <option value="mas_de_seis"
                                            {{ $opinion['6_anios'] == 'mas_de_seis' ? 'selected' : '' }}>
                                            Más de seis años</option>
                                    </select>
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
                                    <select class="form-control" name="7_frecuencia" required id="7_frecuencia">
                                        <option value="diario" {{ $opinion['7_frecuencia'] == 'diario' ? 'selected' : '' }}>
                                            Diario</option>
                                        <option value="semanal"
                                            {{ $opinion['7_frecuencia'] == 'semanal' ? 'selected' : '' }}>
                                            Semanal</option>
                                        <option value="mensual"
                                            {{ $opinion['7_frecuencia'] == 'mensual' ? 'selected' : '' }}>
                                            Mensual</option>
                                        <option value="raramente"
                                            {{ $opinion['7_frecuencia'] == 'raramente' ? 'selected' : '' }}>
                                            Raramente</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>3. ¿Qué tan accesible son los siguientes aspectos o servicios de los sistemas de gestión
                                    institucional administrativa y académica que brinda la UNASAM?</b>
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
                                                Acceso al Sistema de Información de su dependencia.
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
                                                Fluida información y comunicación entre las dependencias administrativas y académicas.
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
                                                El sistema responde de manera rápida cuando lo usas.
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
                                                Inter operatividad de verificación de información con otras instituciones del estado vía web.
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
                                                Sistema centralizado de gestión de la información de la comunidad universitaria.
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
                                                Sistemas de información que dispone su unidad es oportuna, actual y fácilmente accesible.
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
                                                Integración del Sistema información en el desempeño de las tareas que usted realiza.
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
                                        <tr>
                                            <td>
                                                Capacitación actualizada de los cambios del Sistema de Información.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_h" value="muy_bueno" required
                                                        {{ $opinion['7_h'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_h" value="bueno" required
                                                        {{ $opinion['7_h'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_h" value="regular" required
                                                        {{ $opinion['7_h'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_h" value="malo" required
                                                        {{ $opinion['7_h'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_h" value="muy_malo" required
                                                        {{ $opinion['7_h'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Auditorios con alta tecnología de audio y video de tu escuela.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_i" value="muy_bueno" required
                                                        {{ $opinion['7_i'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_i" value="bueno" required
                                                        {{ $opinion['7_i'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_i" value="regular" required
                                                        {{ $opinion['7_i'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_i" value="malo" required
                                                        {{ $opinion['7_i'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_i" value="muy_malo" required
                                                        {{ $opinion['7_i'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Auditorios implementados para desarrollo de cursos online nacionales e internacionales.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_j" value="muy_bueno" required
                                                        {{ $opinion['7_j'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_j" value="bueno" required
                                                        {{ $opinion['7_j'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_j" value="regular" required
                                                        {{ $opinion['7_j'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_j" value="malo" required
                                                        {{ $opinion['7_j'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_j" value="muy_malo" required
                                                        {{ $opinion['7_j'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Salas de reuniones con sistemas de video conferencia.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_k" value="muy_bueno" required
                                                        {{ $opinion['7_k'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_k" value="bueno" required
                                                        {{ $opinion['7_k'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_k" value="regular" required
                                                        {{ $opinion['7_k'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_k" value="malo" required
                                                        {{ $opinion['7_k'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_k" value="muy_malo" required
                                                        {{ $opinion['7_k'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Pizarras interactivas en aulas y/o auditorios.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="7_l" value="muy_bueno" required
                                                        {{ $opinion['7_l'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="7_l" value="bueno" required
                                                        {{ $opinion['7_l'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="7_l" value="regular" required
                                                        {{ $opinion['7_l'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="7_l" value="malo" required
                                                        {{ $opinion['7_l'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="7_l" value="muy_malo" required
                                                        {{ $opinion['7_l'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>4. Herramientas Tecnológicas</b>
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
                                                La cobertura de servicio de Wifi, ancho de banda, capacitación.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_a" value="muy_bueno" required
                                                        {{ $opinion['8_a'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_a" value="bueno" required
                                                        {{ $opinion['8_a'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_a" value="regular" required
                                                        {{ $opinion['8_a'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_a" value="malo" required
                                                        {{ $opinion['8_a'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_a" value="muy_malo" required
                                                        {{ $opinion['8_a'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Satisfacción con la velocidad de Wifi (red).
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_b" value="muy_bueno" required
                                                        {{ $opinion['8_b'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_b" value="bueno" required
                                                        {{ $opinion['8_b'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_b" value="regular" required
                                                        {{ $opinion['8_b'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_b" value="malo" required
                                                        {{ $opinion['8_b'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_b" value="muy_malo" required
                                                        {{ $opinion['8_b'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Software de gestión para las actividades académicas y administrativas.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_c" value="muy_bueno" required
                                                        {{ $opinion['8_c'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_c" value="bueno" required
                                                        {{ $opinion['8_c'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_c" value="regular" required
                                                        {{ $opinion['8_c'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_c" value="malo" required
                                                        {{ $opinion['8_c'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_c" value="muy_malo" required
                                                        {{ $opinion['8_c'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Softwares de gestión para las actividades de investigación.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_d" value="muy_bueno" required
                                                        {{ $opinion['8_d'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_d" value="bueno" required
                                                        {{ $opinion['8_d'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_d" value="regular" required
                                                        {{ $opinion['8_d'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_d" value="malo" required
                                                        {{ $opinion['8_d'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_d" value="muy_malo" required
                                                        {{ $opinion['8_d'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Calidad del soporte técnico disponible para el sistema de información académica y administrativa.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_e" value="muy_bueno" required
                                                        {{ $opinion['8_e'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_e" value="bueno" required
                                                        {{ $opinion['8_e'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_e" value="regular" required
                                                        {{ $opinion['8_e'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_e" value="malo" required
                                                        {{ $opinion['8_e'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_e" value="muy_malo" required
                                                        {{ $opinion['8_e'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Frecuencia experimentas problemas técnicos al usar el sistema.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_f" value="muy_bueno" required
                                                        {{ $opinion['8_f'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_f" value="bueno" required
                                                        {{ $opinion['8_f'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_f" value="regular" required
                                                        {{ $opinion['8_f'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_f" value="malo" required
                                                        {{ $opinion['8_f'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_f" value="muy_malo" required
                                                        {{ $opinion['8_f'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Nuevas aplicaciones de acuerdo a las necesidades internas y/o externas.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_g" value="muy_bueno" required
                                                        {{ $opinion['8_g'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_g" value="bueno" required
                                                        {{ $opinion['8_g'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_g" value="regular" required
                                                        {{ $opinion['8_g'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_g" value="malo" required
                                                        {{ $opinion['8_g'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_g" value="muy_malo" required
                                                        {{ $opinion['8_g'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Capacitación oportuna acerca de los sistemas de información académicas y administrativas.
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-mint btn-block">
                                                    <input type="radio" name="8_h" value="muy_bueno" required
                                                        {{ $opinion['8_h'] == 'muy_bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-success btn-block">
                                                    <input type="radio" name="8_h" value="bueno" required
                                                        {{ $opinion['8_h'] == 'bueno' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-info btn-block">
                                                    <input type="radio" name="8_h" value="regular" required
                                                        {{ $opinion['8_h'] == 'regular' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-warning btn-block">
                                                    <input type="radio" name="8_h" value="malo" required
                                                        {{ $opinion['8_h'] == 'malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                            <td class="text-center">
                                                <label
                                                    class="mar-no form-radio form-icon form-no-label btn btn-default btn-hover-danger btn-block">
                                                    <input type="radio" name="8_h" value="muy_malo" required
                                                        {{ $opinion['8_h'] == 'muy_malo' ? 'checked' : '' }}>
                                                </label>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <b>5. ¿Tienes algún comentario adicional o sugerencia sobre el sistema de gestión académica?</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mar-top">
                                <div class="form-group">
                                    <textarea name="adicionales" id="adicionales" class="form-control" rows="5">{{ $opinion['adicionales'] }}</textarea>  
                                </div>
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
