<div class="panel">
    <div class="panel-heading">
        <h3 class="panel-title">Mis cursos</h3>
    </div>
    <div class="panel-body">
        @if(count($cursos)>0)
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" style="font-size: 11px">
                    <thead>
                    <tr>
                        <th>N°</th>
                        <th>Código</th>
                        <th>Grupo</th>
                        <th width="50%">Curso</th>
                        <th width="10%">Ciclo</th>
                        <th width="10%">Créditos</th>
                        <th width="10%">Vez</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cursos as $key=>$curso)
                        <tr>
                            <td class="text-center">{{$key+1}}</td>
                            <td>{{$curso->Curricula}}{{$curso->Curso}}</td>
                            <td>{{$curso->Seccion}} - {{$curso->Grupo}}</td>
                            <td>{{$curso?$curso->curso->Nombre:''}}</td>
                            <td>{{$curso?$curso->curso->Ciclo:''}}</td>
                            <td>{{$curso?$curso->curso->NumeroCreditos:''}}</td>
                            <td>{{$curso->veces}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="5" class="text-bold texxt-right">Créditos:</td>
                        <td class="text-bold">{{$cursos->sum('curso.NumeroCreditos')}}</td>
                        <td></td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <strong>No se encuentra matriculado este semestre.</strong>
            </div>
        @endif
    </div>
</div>
