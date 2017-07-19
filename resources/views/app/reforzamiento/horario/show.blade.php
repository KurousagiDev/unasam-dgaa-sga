@extends('layout.principal')
@section('pagetitle', 'Horario - Reforzamiento Académico')

{{--Content--}}
@section('content')
    <div class="row">
        <div class="col-md-12">
        </div>
    </div>
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h2 class="panel-title">Horario clases de reforzamiento académico 2017-1</h2>
                </div>
                <div class="panel-body">
                    <div id="demo-carousel" class="carousel slide" data-ride="carousel">

                        <ul class="pagination">
                            <li><a data-slide="prev" href="#demo-carousel" class="ti-arrow-left"></a></li>
                            <li><a href="#" data-slide-to="0" class="active" data-target="#demo-carousel">1</a></li>
                            <li><a href="#" data-slide-to="1" data-target="#demo-carousel">2</a></li>
                            <li><a href="#" data-slide-to="2" data-target="#demo-carousel">3</a></li>
                            <li><a href="#" data-slide-to="3" data-target="#demo-carousel">4</a></li>
                            <li><a href="#" data-slide-to="4" data-target="#demo-carousel">5</a></li>
                            <li><a href="#" data-slide-to="5" data-target="#demo-carousel">6</a></li>
                            <li><a data-slide="next" href="#demo-carousel" class="ti-arrow-right"></a></li>
                        </ul>

                        <div class="carousel-inner text-center">

                            <!--Item 1-->
                            <div class="item active">
                                <div class="col-md-12">
                                    <h3>Inicio 05/07/2017</h3>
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
                                            <td style="background-color: #FFFF99">FISICA II <br> Aula: K401 - FIC <br>
                                                Chanducas Tantaleán Heber
                                            </td>
                                            <td></td>
                                            <td style="background-color: #FFFF99">FISICA I <br> Aula: K501 - FIC <br>
                                                Camacho Mamani
                                                Wilson
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>10:00 - 11:00</td>
                                            <td></td>
                                            <td style="background-color: #FFFF99">FISICA II <br> Aula: K401 - FIC <br>
                                                Chanducas Tantaleán Heber
                                            </td>
                                            <td></td>
                                            <td style="background-color: #FFFF99">FISICA I<br> Aula: K501 - FIC <br>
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

                            <!--Item 2-->
                            <div class="item">
                                <div class="col-md-12">
                                    <h3>Inicio 10/07/2017</h3>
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

                            <!--Item 3-->

                            <div class="item">
                                <div class="col-md-12">
                                    <h3>Inicio 05/07/2017</h3>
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
                            <div class="item">
                                <div class="col-md-12">
                                    <h3>Inicio 05/07/2017</h3>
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
                                            <td style="background-color: #3366FF">Matemática II <br> DBU - 2do piso <br>
                                                Miranda Vega Robert
                                            </td>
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
                                            <td style="background-color: #3366FF">Matemática II <br> DBU - 2do piso <br>
                                                Miranda Vega Robert
                                            </td>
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
                            <div class="item">
                                <div class="col-md-12">
                                    <h3>Inicio 05/07/2017</h3>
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
                                                Guzmán Alor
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
                                            <td style="background-color: #9966FF">Estadística General <br> Auditorio Shancayan - 2do piso <br>
                                                Llanos Tiznado Jorge
                                            </td>
                                            <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                                                Guzmán Alor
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
                                            <td style="background-color: #9966FF">Estadística General <br> Auditorio Shancayan - 2do piso <br>
                                                Llanos Tiznado Jorge
                                            </td>
                                            <td style="background-color: #FF3366">Física I <br> Auditorio Shancayan - 2do piso <br>
                                                Guzmán Alor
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
                            <div class="item">
                                <h1 class="text-main">CLASES DE REFORZAMIENTO ACADEMICO – 2017-I <br>
                                    <small> FECHA DE INICIO 05 DE JULIO DEL PRESENTE AÑO</small>
                                </h1>

                                <h4>
                                    SE COMUNICA A TODOS LOS ESTUDIANTES QUE SE ENCUENTRAN EN RIESGO ACADEMICO,
                                    CORRESPONDIENTE AL SEMESTRE 2017-I; APERSONARSE A LA JEFATURA DE LA UNIDAD DE SALUD
                                    Y PSICOPEDAGOGIA (Mag. Bibiana Flores) Y AL SERVICIO DE PSICOLOGIA (Bach. Lourdes
                                    Caamaño) DE LA DIRECCION DE BIENESTAR UNIVERSITARIO - CIUDAD UNIVERSITARIA -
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

                        <!--carousel-control-->
                        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
                        <a class="carousel-control left" data-slide="prev" href="#demo-carousel"><i
                                    class="ti-arrow-left icon-2x"></i></a>
                        <a class="carousel-control right" data-slide="next" href="#demo-carousel"><i
                                    class="ti-arrow-right icon-2x"></i></a>
                        <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        td {
            font-weight: bold !important;
            text-align: center !important;
            vertical-align: middle !important;
        }
    </style>
@endsection
@section('js')

@endsection