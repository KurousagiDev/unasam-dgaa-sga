<div class="row no-break">
    <div class="col-xs-12 mar-btm pad-lft">
        <b>12. Recursos</b><br>
    </div>
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>12.1. Recursos humanos</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>12.1.1. Personal directivo</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th class="text-center"><b>Cargo</b>
                </th>
                <th class="text-center"><b>Nombres y Apellidos</b></th>
                <th class="text-center"><b>Último Grado</b></th>
                <th class="text-center"><b>Condición en el cargo</b></th>
                <th width="25%" class="text-center"><b>Período de vigencia</b></th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->personaldirectivo as $personal)
                <tr>
                    <td>{{utf8_encode($personal->cargo)}}</td>
                    <td>{{utf8_encode($personal->nombre_completo)}}</td>
                    <td>{{$personal->ultimo_grado}}</td>
                    <td>{{$personal->condicion_cargo}}</td>
                    <td>F.I.: {{$personal->fecha_inicio}}<br>
                        F.T.: {{$personal->fecha_termino}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>12.1.2. Plana docente</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>Docente nombrados</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th class="text-center"><b>N°</b></th>
                <th class="text-center"><b>Nombres y Apellidos</b></th>
                <th class="text-center"><b>Grado Académico</b></th>
                <th class="text-center"><b>Título profesional</b></th>
                <th width="25%" class="text-center"><b>Especialidad</b></th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->nombrados as $key=>$nombrado)
                <tr>
                    <td>{{$key+1}}</td>
                    <td class="text-left">{{$nombrado->nombre_completo}}</td>
                    <td class="text-left">{{$nombrado->grado}}</td>
                    <td class="text-left">{{$nombrado->titulo}}</td>
                    <td class="text-left">{{$nombrado->especialidad}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="row no-break">
    <div class="col-xs-12 mar-top pad-lft-3">
        <b>Docente contratados</b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        <table class="table table-responsive table-bordered table-condensed">
            <thead>
            <tr class="bg-gray">
                <th class="text-center"><b>N°</b></th>
                <th class="text-center"><b>Nombres y Apellidos</b></th>
                <th class="text-center"><b>Grado Académico</b></th>
                <th class="text-center"><b>Título profesional</b></th>
                <th width="25%" class="text-center"><b>Especialidad</b></th>
            </tr>
            </thead>
            <tbody>
            @foreach($plan->contratados as $key=>$nombrado)
                <tr>
                    <td>{{$key+1}}</td>
                    <td class="text-left">{{$nombrado->nombre_completo}}</td>
                    <td class="text-left">{{$nombrado->grado}}</td>
                    <td class="text-left">{{$nombrado->titulo}}</td>
                    <td class="text-left">{{$nombrado->especialidad}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row no-break break-before">
    <div class="col-xs-12 mar-top pad-lft-2">
        <b>12.2. Infraestructura y equipamiento: </b>
    </div>
    <div class="col-xs-12 mar-top pad-lft-3">
        @foreach($plan->tipo_ambiente as $key=>$ambiente)
            <div class="col-xs-12">
                <p><b>12.2.{{$key+1}}. {{utf8_encode($ambiente->descripcion)}}</b></p><br>
            </div>
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <tbody>
                    <tr class="bg-gray">
                        <th class="text-center"><b>Cant.</b></th>
                        <th class="text-center"><b>Cap.</b></th>
                        <th class="text-center"><b>Mobiliario</b></th>
                        <th class="text-center"><b>Equipamiento</b></th>
                    </tr>
                    @foreach($ambiente->infraestructura as $infra)
                        <tr>
                            <td class="text-center">{{$infra->cantidad}}</td>
                            <td class="text-center">{{$infra->capacidad}}</td>
                            <td>
                                <ul>
                                    @foreach($infra->mobiliario as $mobi)
                                        <li>{{utf8_encode($mobi->descripcion)}}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <ul>
                                    @foreach($infra->equipamiento as $equi)
                                        <li>{{utf8_encode($equi->descripcion)}}</li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
            <div class="col-xs-12">
                <p><b>12.2.{{count($plan->tipo_ambiente)+1}}. Medios y recursos didácticos</b></p><br>
            </div>
            <div class="col-xs-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                    <tr class="bg-gray">
                        <th class="text-center"><b>Cantidad</b></th>
                        <th class="text-center"><b>Descripción</b></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($plan->recursosdidacticos as $recurso)
                        <tr align="center">
                            <td>{{$recurso->cantidad}}</td>
                            <td>{{utf8_encode($recurso->descripcion)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
    </div>

</div>