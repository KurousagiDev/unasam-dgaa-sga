@extends('layout.principal')
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Descarga de sílabos</h3>
                </div>
                <div class="panel-body">
                    <h5>Seleccione el semestre: </h5>

                    <form action="{{route('silabo.export')}}" method="POST">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <select name="semestre" id="semestre" class="form-control">
                                        @foreach($semestres as $semestre)
                                            <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <button role="submit" class="btn btn-primary">Descargar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection