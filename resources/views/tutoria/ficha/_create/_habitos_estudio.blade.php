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
            @foreach($habitos as $habito)
                <tr>
                    <td style="vertical-align: middle">{{$habito->nombre}}</td>
                    <td class="text-center">
                        <div class="checkbox mar-no">
                            <input id="cursos_con_carga{{$habito->id}}" name="cursos_con_carga{{$habito->id}}"
                                   class="magic-checkbox" type="checkbox"
                                   v-model="ficha.habitos_estudio" value="{{$habito->id}}">
                            <label for="cursos_con_carga{{$habito->id}}"></label>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>