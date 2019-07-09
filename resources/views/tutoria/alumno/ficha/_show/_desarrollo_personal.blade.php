<div class="row">
    <div class="col-xs-9">
        <table class="table table-bordered table-condensed">
            <thead>
            <tr>
                <th>Items</th>
                <th>Sí/No</th>
            </tr>
            </thead>
            <tbody>
            @foreach($desarrollos as $desarrollo)
                <tr>
                    <td style="vertical-align: middle">{{$desarrollo->nombre}}</td>
                    <td class="text-center">
                        {{in_array($desarrollo->id, $ficha->desarrollo_personal->pluck('id')->toArray())?'X':''}}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>