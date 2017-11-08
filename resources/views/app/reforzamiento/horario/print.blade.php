@extends('print.layout')

@section('title', 'Horario - Reforzamiento Académico')

@section('content')
    <div class="container" style="page-break-after: always">
        <div class="row">
            <div class="col-xs-12" style="text-align: center; vertical-align: middle">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Direccion de bienestar universitario <br>
                    <small> UNIDAD DE SALUD Y PSICOPEDAGOGÍA</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horario
                    <small>Clases de reforzamiento academico 2017-2</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-main">CLASES DE REFORZAMIENTO ACADEMICO – 2017-II <br>
                </h2>

                <h4 style="text-space: 10px">
                    SE COMUNICA A TODOS LOS ESTUDIANTES QUE SE ENCUENTRAN EN RIESGO ACADEMICO,
                    CORRESPONDIENTE AL SEMESTRE 2017-II; APERSONARSE AL SERVICIO DE PSICOLOGIA (Bach. Lourdes Caamaño)
                    DE LA DIRECCION DE BIENESTAR UNIVERSITARIO - CIUDAD UNIVERSITARIA -
                    SHANCAYAN PARA REALIZAR SU INSCRIPCIÓN EN LOS CURSOS QUE SE DICTAN POR REFORZAMIENTO ACADÉMICO.
                    A FIN DE REALIZAR SU INSCRIPCION, EN EL HORARIO DE OFICINA de 8:00 a.m. a 1:00 p.m.
                    y de 2:00 p.m. a 4:00 p.m.

                    <hr>
                    LAS CLASES SE REALIZARÁN EN LAS AULA I403 (FACULTAD DE INGENIERÍA DE MINAS), K500, K501 Y K502
                    (FACULTAD DE INGENIERÍA CIVIL)
                </h4>

                <p class=text-right>
                    DBU / USYP
                </p>
            </div>
        </div>
    </div>
    <div class="container" style="page-break-after: always">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Direccion de bienestar universitario <br>
                    <small> UNIDAD DE SALUD Y PSICOPEDAGOGÍA</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horario
                    <small>Clases de reforzamiento academico 2017-2</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 1
                    <!--small>Inicio 06/07/2017</small-->
                </h4>
                <hr>
                <h2>
                    Aula:
                    <small>I403</small>
                </h2>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr class="bold">
                        <th width="10%">HORA</th>
                        <th width="15%">LUNES</th>
                        <th width="15%">MARTES</th>
                        <th width="15%">MIERCOLES</th>
                        <th width="15%">JUEVES</th>
                        <th width="15%">VIERNES</th>
                        <th width="15%">SABADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>7:00 - 9:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>HIDROLOGÍA <br> Toribio Reyes</td>
                    </tr>
                    <tr>
                        <td>8:00 - 9:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>HIDROLOGÍA <br> Toribio Reyes</td>
                    </tr>
                    <tr>
                        <td>9:00 - 10:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>MATEMÁTICA II <br> Robert Miranda Vega</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>MATEMÁTICA II <br> Robert Miranda Vega</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>11:00 - 12:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>13:00 - 14:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>14:00 - 15:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                        <td></td>
                        <td>QUÍMICA ORGÁNICA <br> Flormila Vicuña Perez</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                        <td></td>
                        <td>QUÍMICA ORGÁNICA <br> Flormila Vicuña Perez</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td>MATEMÁTICA II <br> Robert Miranda Vega</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>QUÍMICA ORGÁNICA <br> Flormila Vicuña Perez</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>18:00 - 19:00</td>
                        <td>MATEMÁTICA II <br> Robert Miranda Vega</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>QUÍMICA ORGÁNICA <br> Flormila Vicuña Perez</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>19:00 - 20:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>20:00 - 21:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>21:00 - 22:00</td>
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
    </div>
    <div class="container" style="page-break-after: always">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Direccion de bienestar universitario <br>
                    <small> UNIDAD DE SALUD Y PSICOPEDAGOGÍA</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horario
                    <small>Clases de reforzamiento academico 2017-2</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 2
                    <!--small>Inicio 06/07/2017</small-->
                </h4>
                <hr>
                <h2>
                    Aula:
                    <small>K502</small>
                </h2>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr class="bold">
                        <th width="10%">HORA</th>
                        <th width="15%">LUNES</th>
                        <th width="15%">MARTES</th>
                        <th width="15%">MIERCOLES</th>
                        <th width="15%">JUEVES</th>
                        <th width="15%">VIERNES</th>
                        <th width="15%">SABADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>7:00 - 8:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>8:00 - 9:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>9:00 - 10:00</td>
                        <td>ESTADÍSTICA <br>Walter Varela Rojas</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>ESTADÍSTICA <br>Walter Varela Rojas</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td>ESTADÍSTICA <br>Walter Varela Rojas</td>
                        <td></td>
                        <td></td>
                        <td>ESTADÍSTICA I <br> Jorge Llanos Tiznado</td>
                        <td>ESTADÍSTICA <br>Walter Varela Rojas</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>11:00 - 12:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>ESTADÍSTICA I <br> Jorge Llanos Tiznado</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>13:00 - 14:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>14:00 - 15:00</td>
                        <td></td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Rosario Pari Soto</td>
                        <td></td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Rosario Pari Soto</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td></td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Rosario Pari Soto</td>
                        <td></td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Rosario Pari Soto</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Luisa Pari Soto</td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Luisa Pari Soto</td>
                        <td></td>
                        <td>FÍSICA I <br> Wilson Camacho Mamani</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Luisa Pari Soto</td>
                        <td>MATEMÁTICA BÁSICA <br> Andrea Luisa Pari Soto</td>
                        <td></td>
                        <td>FÍSICA I <br> Wilson Camacho Mamani</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>18:00 - 19:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>19:00 - 20:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>20:00 - 21:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>21:00 - 22:00</td>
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
    </div>
    <div class="container" style="page-break-after: always">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Direccion de bienestar universitario <br>
                    <small> UNIDAD DE SALUD Y PSICOPEDAGOGÍA</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horario
                    <small>Clases de reforzamiento academico 2017-2</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 3
                    <!--small>Inicio 06/07/2017</small-->
                </h4>

                <h2>
                    Aula:
                    <small>K500</small>
                </h2>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr class="bold">
                        <th width="10%">HORA</th>
                        <th width="15%">LUNES</th>
                        <th width="15%">MARTES</th>
                        <th width="15%">MIERCOLES</th>
                        <th width="15%">JUEVES</th>
                        <th width="15%">VIERNES</th>
                        <th width="15%">SABADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>7:00 - 8:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>8:00 - 9:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>9:00 - 10:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>11:00 - 12:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>13:00 - 14:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>14:00 - 15:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td>MATEMÁTICA I <br> Elí Monzón Briceño</td>
                        <td>MATEMÁTICA I <br> Elí Monzón Briceño</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                            <td></td>                 
                            <td>FÍSICA II <br> Heber Chanducas Tantaleán</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td>MATEMÁTICA I <br> Elí Monzón Briceño</td>
                        <td>MATEMÁTICA I <br> Elí Monzón Briceño</td>
                        <td>QUÍMICA I <br> Paul Salvador</td>
                        <td></td>
                        <td>FÍSICA II <br> Heber Chanducas Tantaleán</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>18:00 - 19:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>19:00 - 20:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>20:00 - 21:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>21:00 - 22:00</td>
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
    </div>
    {{--}}<div class="container" style="page-break-after: always">
        <div class="row">
            <div class="col-xs-12">
                <img src="{{ public_path() .'/images/logo_frase_md.png'}}"
                     style="float: left;"
                     width="350px" height="90px" alt="Unasam">
                <h4 class="text-center pull-right">Direccion de bienestar universitario <br>
                    <small> UNIDAD DE SALUD Y PSICOPEDAGOGÍA</small>
                </h4>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xs-8">
                <h3>Horario
                    <small>Clases de reforzamiento academico 2017-2</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 4
                    <!--small>Inicio 06/07/2017</small-->
                </h4>

                <h2>
                    Aula:
                    <small>K501</small>
                </h2>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 11px">
                    <thead>
                    <tr class="bold">
                        <th width="10%">HORA</th>
                        <th width="15%">LUNES</th>
                        <th width="15%">MARTES</th>
                        <th width="15%">MIERCOLES</th>
                        <th width="15%">JUEVES</th>
                        <th width="15%">VIERNES</th>
                        <th width="15%">SABADO</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>7:00 - 8:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>8:00 - 9:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>9:00 - 10:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>11:00 - 12:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>13:00 - 14:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>14:00 - 15:00</td>
                        <td></td>
                        <td>ESTADÍSTICA I <br> Jorge Llanos Tiznado</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td></td>
                        <td>ESTADÍSTICA I <br> Jorge Llanos Tiznado</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>18:00 - 19:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>19:00 - 20:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>20:00 - 21:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>21:00 - 22:00</td>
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
    </div>--}}
@endsection
@section('css')
    <style>
        td, table, thead, th {
            border-color: #7f7f7f !important;
        }

        td {
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>
@endsection