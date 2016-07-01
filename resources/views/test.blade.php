@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Inicio</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row">
        <div class="col-md-6">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Escuela</th>
                    <th>Curricula</th>
                    <th>Curso</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cursos as $curso)
                    <tr>
                        <td>{{$curso->escuela}}</td>
                        <td>{{$curso->curricula}}</td>
                        <td>{{$curso->curso}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Escuela</th>
                    <th>Curricula</th>
                    <th>Curso</th>
                </tr>
                </thead>
                <tbody>
                @foreach($silabos as $silabo)
                    <tr>
                        <td>{{$silabo->escuela}}</td>
                        <td>{{$silabo->curricula}}</td>
                        <td>{{$silabo->curso}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $('#Home').addClass('active');
    </script>
@endsection