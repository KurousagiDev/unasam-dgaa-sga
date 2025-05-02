
<div class="row pad-lft">
    <div class="col-xs-12">
        <p><b>9. Diseño del silabo</b></p><br>

    </div>
</div>
<div class="row pad-lft break-after">
    <div class="col-xs-12">
        <div class="row pad-lft">
            <div class="row">
                <div class="col-xs-12 text-center">
                    <p><b>SÍLABO DE </b></p>
                </div>
            </div>
            {{--I. Identificación--}}
            <div class="row" style="margin-top: 20px">
                <div class="col-xs-12">
                    <p><b>I. IDENTIFICACIÓN</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-3">
                    <p><b>1.1. Facultad:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.2. Escuela Profesional:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.3. Carrera Profesional:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-5">
                    <p><b>1.4. Semestre Académico:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.5. Ciclo Académico:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.6. Código del curso:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.7. Créditos:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.8. Requisitos:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.9. Extensión horaria:</b></p>
                </div>
                <div class="col-xs-6">
                    <p><b>Teoría:</b></p>
                    <p><b>Practica:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.10. Duración:</b></p>
                </div>
                <div class="col-xs-8">
                    <p><b>Fecha de inicio:</b></p>
                    <p><b>Fecha de término:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-4">
                    <p><b>1.11. Docente:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-3">
                    <p><b>1.12. Condición:</b></p>
                </div>
                <div class="col-xs-9">
                    <p><b>Categoría:</b></p>
                    <p><b>Dedicación:</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-3">
                    <p><b>1.13. Email:</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>II. SUMILLA</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>2.1. Resumen</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>2.2. Relación con el perfil del egresado</b></p>
                </div>
                <div class="pad-lft">
                    <div class="pad-lft">
                        <div class="col-xs-12 pad-lft">
                            <p><b>2.2.1. Competencia genérica o específica</b></p>
                        </div>
                    </div>
                </div>
                <div class="pad-lft">
                    <div class="pad-lft">
                        <div class="col-xs-12 pad-lft">
                            <p><b>2.2.2. Unidad de competencia</b></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>2.3. Capacidades</b></p>
                </div>
            </div>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>2.4. Problemas</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>III. PROGRAMACIÓN Y EVALUACIÓN</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>3.1. Programación de contenidos y actividades</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <table class="table table-responsive table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                    1:</b>
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="2" class="text-center">Semana</th>
                            <th colspan="3" class="text-center">Contenidos</th>
                            <th rowspan="2" class="text-center">Actividades</th>
                            <th rowspan="2" class="text-center">Recurso(s)</th>
                        </tr>
                        <tr>
                            <th class="text-center">Saber</th>
                            <th class="text-center">Saber hacer</th>
                            <th class="text-center">Saber ser</th>
                        </tr>
                        </thead>
                        <tbody>
                        @for($i=0;$i<4;$i++)
                            <tr align="center">
                                <td>{{$i+1}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <table class="table table-responsive table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th colspan="6" class="text-center"><b>Unidad Didáctica
                                    2:</b>
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="2" class="text-center">Semana</th>
                            <th colspan="3" class="text-center">Contenidos</th>
                            <th rowspan="2" class="text-center">Actividades</th>
                            <th rowspan="2" class="text-center">Recurso(s)</th>
                        </tr>
                        <tr>
                            <th class="text-center">Saber</th>
                            <th class="text-center">Saber hacer</th>
                            <th class="text-center">Saber ser</th>
                        </tr>
                        </thead>
                        <tbody>
                        @for($i=0;$i<4;$i++)
                            <tr align="center">
                                <td>{{$i+1}}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>3.2. Procedimientos de evaluación</b></p>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <table class="table table-responsive table-bordered table-condensed">
                        <thead>
                        <tr>
                            <th>Unidad didáctica</th>
                            <th>Indicadores de evaluación</th>
                            <th>Instrumentos</th>
                            <th>Procedimientos</th>
                            <th>Evidencia o producto</th>
                            <th>Peso</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <div class="row pad-lft">
                <div class="col-xs-12">
                    <p><b>3.3. Sistema de evaluación</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>IV. INVESTIGACIÓN FORMATIVA</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>V. RESPONSABILIDAD SOCIAL</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>VI. CONSEJERÍA/ORIENTACIÓN</b></p>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-xs-12">
                    <p><b>VII. REFERENCIAS BIBLIOGRÁFICAS</b></p>
                </div>
            </div>
        </div>
    </div>
</div>