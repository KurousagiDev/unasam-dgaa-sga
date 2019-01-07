<div class="row">
    <div class="col-md-9">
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
                        <div class="checkbox mar-no">
                            <input id="desarrollo{{$desarrollo->id}}" name="desarrollo{{$desarrollo->id}}" class="magic-checkbox" type="checkbox"
                                   v-model="ficha.desarrollos_personales" value="{{$desarrollo->id}}">
                            <label for="desarrollo{{$desarrollo->id}}"></label>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>