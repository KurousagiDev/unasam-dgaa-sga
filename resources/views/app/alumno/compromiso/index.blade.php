@extends('layout.principal')
@section('content')
    @include('app.alumno.matricula.create.modal_aceptar_terminos')
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            $('#modal_aceptar_terminos').modal('show');
        });
    </script>
@endsection