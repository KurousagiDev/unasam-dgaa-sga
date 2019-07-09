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
            @foreach($habitos as $habito)
                <tr>
                    <td style="vertical-align: middle">{{$habito->nombre}}</td>
                    <td class="text-center">
                       {{in_array($habito->id, $ficha->habitos_estudio->pluck('id')->toArray())?'X':''}}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>