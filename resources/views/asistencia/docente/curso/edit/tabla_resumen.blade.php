<table class="table table-condensed table-bordered" style="font-size: 12px; font-color: #444">
    <thead>
    <tr class="bg-gray-dark">
        <th class="text-center">CONDICIÓN</th>
        <th class="text-center">CANTIDAD</th>
        <th class="text-center">%</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="text-bold">Inasistentes</td>
        <td>
            <span class="label label-danger">@{{ inasistentes }}</span>
        </td>
        <td class="text-right"> @{{ formateDecimales((inasistentes/(asistentes+inasistentes))*100) }}%</td>
    </tr>
    <tr>
        <td class="text-bold">Asistentes</td>
        <td><span class="label label-success">@{{ asistentes }}</span></td>
        <td class="text-right">@{{ formateDecimales((asistentes/(asistentes+inasistentes))*100) }}%</td>
    </tr>
    <td class="text-bold">TOTAL</td>
    <td class="text-bold">@{{inasistentes+asistentes}}</td>
    <td class="text-right">100%</td>
    </tbody>
</table>
