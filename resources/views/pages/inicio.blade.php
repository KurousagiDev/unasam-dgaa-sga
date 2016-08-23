@extends('layout.principal')
@section('title')
    <h1 class="page-header text-overflow">Semestre activo: {{config('settings')->semestre}}</h1>
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div class="row">
        @if(guard()=='alumno')
            @include('home.alumno')
        @endif

        @if(guard()=='admin')
            @include('home.admin')
        @endif

        @if(guard()=='docente')
            @include('home.docente')
        @endif
    </div>
@endsection
@section('js')
    <script>
        $('#Home').addClass('active');
    </script>
@endsection