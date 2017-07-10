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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-main">CLASES DE REFORZAMIENTO ACADEMICO – 2017-I <br>
                    <small> FECHA DE INICIO 05 DE JULIO DEL PRESENTE AÑO</small>
                </h2>

                <h4 style="text-space: 10px">
                    SE COMUNICA A TODOS LOS ESTUDIANTES QUE SE ENCUENTRAN EN RIESGO ACADEMICO,
                    CORRESPONDIENTE AL SEMESTRE 2017-I; APERSONARSE A LA JEFATURA DE LA UNIDAD DE SALUD
                    Y PSICOPEDAGOGIA (Mag. Bibiana Flores) Y AL SERVICIO DE PSICOLOGIA (Bach. Lourdes Caamaño)
                    DE LA DIRECCION DE BIENESTAR UNIVERSITARIO - CIUDAD UNIVERSITARIA -
                    SHANCAYAN.

                    A FIN DE REALIZAR SU INSCRIPCION, EN EL HORARIO DE OFICINA de 8:00 a.m. a 1:00 p.m.
                    y de 2:OO p.m. a 4:00 p.m.
                    PARA ASISTIR A LAS CLASES DE REFORZAMIENTO ACADEMICO, DURANTE EL PRESENTE SEMESTRE
                    ACADEMICO.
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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 1
                    <small>Inicio 05/07/2017</small>
                </h4>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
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
                        <td style="background-color: #FFFF99">FISICA <br> Aula: K401 - FIC <br>
                            Camacho Mamani
                            Wilson
                        </td>
                        <td></td>
                        <td style="background-color: #FFFF99">FISICA <br> Aula: K501 - FIC <br>
                            Camacho Mamani
                            Wilson
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td style="background-color: #FFFF99">FISICA <br> Aula: K401 - FIC <br>
                            Camacho Mamani
                            Wilson
                        </td>
                        <td></td>
                        <td style="background-color: #FFFF99">FISICA <br> Aula:
                            <K5></K5>
                            01 - FIC <br>
                            Camacho Mamani
                            Wilson
                        </td>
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
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td></td>
                        <td style="background-color: #FF99FF">QUIMICA ORGANICA <br> Aula: K402 - FIC
                            <br>
                            Espinoza Muñoz Einer
                        </td>
                        <td></td>
                        <td style="background-color: #FF99FF">QUIMICA ORGANICA <br> Aula: K402 - FIC
                            <br>
                            Espinoza Muñoz Einer
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td></td>
                        <td style="background-color: #FF99FF">QUIMICA ORGANICA <br> Aula: K402 - FIC
                            <br>
                            Espinoza Muñoz Einer
                        </td>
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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 2
                    <small>Inicio 05/07/2017</small>
                </h4>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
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
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td style="background-color: #FFFF99">MATEMÁTICA BÁSICA <br> E406 - FEC <br>
                            Hernandez Medina Edgar
                        </td>
                        <td style="background-color: #FFFF99">MATEMÁTICA BÁSICA <br> E406 - FEC <br>
                            Hernandez Medina Edgar
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td style="background-color: #FFFF99">MATEMÁTICA BÁSICA<br> E406 - FEC <br>
                            Hernandez Medina Edgar
                        </td>
                        <td style="background-color: #FFFF99">MATEMÁTICA BÁSICA<br> E406 - FEC <br>
                            Hernandez Medina Edgar
                        </td>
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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Horario 3
                    <small>Inicio 05/07/2017</small>
                </h4>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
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
                        <td></td>
                        <td style="background-color: #66CC99">MATEMÁTICA I <br> E401 - FEC <br>
                            Monzón Briceño Eli
                        </td>
                        <td></td>
                        <td style="background-color: #66CC99">MATEMÁTICA I <br> E401 - FEC <br>
                            Monzón Briceño Eli
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td></td>
                        <td style="background-color: #66CC99">MATEMÁTICA I <br> E401 - FEC <br>
                            Monzón Briceño Eli
                        </td>
                        <td></td>
                        <td style="background-color: #66CC99">MATEMÁTICA I <br> E401 - FEC <br>
                            Monzón Briceño Eli
                        </td>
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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h3>Horario 4
                    <small>Inicio 05/07/2017</small>
                </h3>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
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
                        <td>Hidrología <br> A100 - FCA <br>
                            Reyes Rodriguez Toribio
                        </td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>Hidrología <br> A100 - FCA <br>
                            Reyes Rodriguez Toribio
                        </td>
                    </tr>
                    <tr>
                        <td>11:00 - 12:00</td>
                        <td></td>
                        <td style="background-color: #FF3366">Física <br> DBU - 2do piso <br>
                            Celis Rojas Ricardo
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td style="background-color: #FF3366">Física <br> DBU - 2do piso <br>
                            Celis Rojas Ricardo
                        </td>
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
                        <td style="background-color: #9966FF">Matemática I <br> DBU - 2do piso <br>
                            Leiva Gonzales Jorge
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="background-color: #00CCFF">Matemática Básica <br> DBU - 2do piso
                            <br>
                            Pari Soto Andrea Rosario
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td style="background-color: #9966FF">Matemática I <br> DBU - 2do piso <br>
                            Leiva Gonzales Jorge
                        </td>
                        <td style="background-color: #33CC99">Cálculo I <br> DBU - 2do piso <br>
                            Silva Adanaque José
                        </td>
                        <td style="background-color: #33CC99">Cálculo I <br> DBU - 2do piso <br>
                            Silva Adanaque José
                        </td>
                        <td></td>
                        <td style="background-color: #00CCFF">Matemática Básica <br> DBU - 2do piso
                            <br>
                            Pari Soto Andrea Rosario
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td style="background-color: #00CCFF">Matemática Básica <br> DBU - 2do piso
                            <br>
                            Pari Soto Andrea Rosario
                        </td>
                        <td style="background-color: #33CC99">Cálculo I <br> DBU - 2do piso <br>
                            Silva Adanaque José
                        </td>
                        <td style="background-color: #33CC99">Cálculo I <br> DBU - 2do piso <br>
                            Silva Adanaque José
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td style="background-color: #00CCFF">Matemática Básica <br> DBU - 2do piso
                            <br>
                            Pari Soto Andrea Rosario
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>18:00 - 19:00</td>
                        <td></td>
                        <td style="background-color: #9966FF">Matemática I <br> DBU - 2do piso <br>
                            Leiva Gonzales Jorge
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>19:00 - 20:00</td>
                        <td></td>
                        <td style="background-color: #9966FF">Matemática I <br> DBU - 2do piso <br>
                            Leiva Gonzales Jorge
                        </td>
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
                    <small>Clases de reforzamiento academico 2017-1</small>
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h3>Horario 5
                    <small>Inicio 05/07/2017</small>
                </h3>
                <hr>
                <table class="table table-bordered table-condensed" style="font-size: 12px">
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
                        <td style="background-color: #FFFF99">BIOLOGIA <br> Auditorio Shancayan <br>
                            Mandujano Irma
                        </td>
                        <td style="background-color: #FFFF99">BIOLOGIA <br> Auditorio Shancayan <br>
                            Mandujano Irma
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>10:00 - 11:00</td>
                        <td></td>
                        <td style="background-color: #FFFF99">BIOLOGIA <br> Auditorio Shancayan <br>
                            Mandujano Irma
                        </td>
                        <td style="background-color: #FFFF99">BIOLOGIA <br> Auditorio Shancayan <br>
                            Mandujano Irma
                        </td>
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
                        <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                            Guzmán Alor Rubén
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>12:00 - 13:00</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                            Guzmán Alor Rubén
                        </td>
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
                        <td style="background-color: #9966FF">Estadística General <br> Auditorio Shancayan - 2do piso
                            <br>
                            Llanos Tiznado Jorge
                        </td>
                        <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                            Guzmán Alor Rubén
                        </td>
                        <td style="background-color: #FF6699">Quimica General <br> Auditorio Shancayan - 2do piso <br>
                            Salvador Jara Paul
                        </td>
                        <td></td>
                        <td style="background-color: #FF6699">Quimica General <br> Auditorio Shancayan - 2do piso <br>
                            Salvador Jara Paul
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>15:00 - 16:00</td>
                        <td style="background-color: #9966FF">Estadística General <br> Auditorio Shancayan - 2do piso
                            <br>
                            Llanos Tiznado Jorge
                        </td>
                        <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                            Guzmán Alor Rubén
                        </td>
                        <td style="background-color: #FF6699">Quimica General <br> Auditorio Shancayan - 2do piso <br>
                            Salvador Jara Paul
                        </td>
                        <td></td>
                        <td style="background-color: #CCFFFF">Matemática III <br> Auditorio Shancayan - 2do piso <br>
                            Olivera Sánchez Juan
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>16:00 - 17:00</td>
                        <td style="background-color: #00CCFF">Estadística I <br> Auditorio Shancayan - 2do piso <br>
                            Maldonado Hugo
                        </td>
                        <td style="background-color: #00CCFF">Estadística I <br> Auditorio Shancayan - 2do piso <br>
                            Maldonado Hugo
                        </td>
                        <td></td>
                        <td style="background-color: #CCFFFF">Matemática III <br> Auditorio Shancayan - 2do piso <br>
                            Olivera Sánchez Juan
                        </td>
                        <td style="background-color: #CCFFFF">Matemática III <br> Auditorio Shancayan - 2do piso <br>
                            Olivera Sánchez Juan
                        </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>17:00 - 18:00</td>
                        <td style="background-color: #00CCFF">Estadística I <br> Auditorio Shancayan - 2do piso <br>
                            Maldonado Hugo
                        </td>
                        <td style="background-color: #00CCFF">Estadística I <br> Auditorio Shancayan - 2do piso <br>
                            Maldonado Hugo
                        </td>
                        <td></td>
                        <td style="background-color: #CCFFFF">Matemática III <br> Auditorio Shancayan - 2do piso <br>
                            Olivera Sánchez Juan
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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