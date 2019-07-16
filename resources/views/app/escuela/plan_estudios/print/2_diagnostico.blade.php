<div class="col-xs-12">
    <p><b>2. Diagnóstico de la carrera profesional de {{utf8_encode(strtolower($escuela->nombre))}}</b></p>
    <br>
    <div class="row mar-lft">
        <div class="col-xs-12">
            <p><b>2.1. Análisis situacional - FODA</b></p><br>
        </div>
    </div>
    <div class="row mar-lft">
        @foreach($plan->diagnosticocarrera as $diagnostico)
            <div class="col-xs-12">
                <p><b>- {{utf8_encode($diagnostico->titulo)}}</b></p><br>
                <table class="table table-responsive table-bordered table-condensed"
                       style="border-radius: 50px; !important; width: 100%; font-size: 32px;"
                       align="center">
                    <tbody class="no-break">
                    <tr>
                        <td width="50%"><b>FORTALEZAS</b></td>
                        <td><b>DEBILIDADES</b></td>
                    </tr>
                    <tr>
                        <td><p>{!! utf8_encode(nl2br($diagnostico->fortalezas)) !!}</p>
                        </td>
                        <td><p>{!! utf8_encode(nl2br($diagnostico->debilidades)) !!}</p>
                        </td>
                    </tr>
                    </tbody>
                    <tbody class="no-break">
                    <tr>
                        <td><b>OPORTUNIDADES</b></td>
                        <td><b>AMENAZAS</b></td>
                    </tr>
                    <tr>
                        <td>
                            <p>{!! utf8_encode(nl2br($diagnostico->oportunidades)) !!}</p>
                        </td>
                        <td><p>{!! utf8_encode(nl2br($diagnostico->amenazas)) !!}</p>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <br><br>
            </div>
        @endforeach
    </div>
</div>