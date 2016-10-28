@extends('layout.principal')
@section('pagetitle', 'Test')

{{--Content--}}
@section('content')
    <div class="row">
        <div class="panel panel-primary" id="app">
            <div class="panel-heading">
                <h3 class="panel-title">Test</h3>
                <input type="hidden" id="alumnos" value="">
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="codigo" class="control-label">Codigo</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" v-model="alumno.alumno"
                                   placeholder="Codigo">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="alumno" class="control-label">Alumno</label>
                            <input type="text" class="form-control" id="alumno" name="alumno"
                                   v-model="alumno.NombreCompleto" placeholder="Alumno">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary" v-on:click="pushAlumno()">Añadir</button>
                    </div>
                </div>
                <div class="row">
                    <label for="search">Busqueda</label><input type="text" id="search" v-model="search">
                    <button id="buscar" v-on:click="searchTable()">Buscar</button>
                    <button id="stop">Stop</button>
                    <button id="restart">Restart</button>
                </div>
                <hr>
                <div class="row" data-target="#table_div" id="table_div">
                    <datatable :table-data.sync="alumnos"></datatable>
                </div>
            </div>
        </div>
    </div>
    {{--
      @foreach($alumnos as $key=>$alumno)
                        <tr>
                            <td>{{$key + 1}}</td>
                            <td>{{$alumno->alumno}}</td>
                            <td>{{$alumno->NombreCompleto}}</td>
                            <td>{{$alumno->escuela->nombre}}</td>
                            <td>{{$alumno->Curricula}}</td>
                            <td>{{$alumno->Varon?'M':'F'}}</td>
                        </tr>
                    @endforeach
    --}}
@endsection
{{--Custom Imports--}}
@section('css')

@endsection
@section('js')
    <script src="{{asset('js/app/semestres/semestres.js')}}">


    </script>
@endsection