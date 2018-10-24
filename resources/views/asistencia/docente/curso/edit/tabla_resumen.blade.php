<table class="table table-condensed table-bordered" style="font-size: 13px; font-color: #888">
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
        <td class="text-bold">@{{ inasistentes }}</td>
        <td class="text-bold"> @{{ formateDecimales((inasistentes/(asistentes+inasistentes))*100) }}</td>
    </tr>
    <tr>
        <td class="text-bold">Asistentes</td>
        <td class="text-bold"> @{{ asistentes }}</td>
        <td class="text-bold">@{{ formateDecimales((asistentes/(asistentes+inasistentes))*100) }}</td>
    </tr>
    <td class="text-bold">TOTAL</td>
    <td class="text-bold">@{{inasistentes+asistentes}}</td>
    <td></td>
    </tbody>
</table>
