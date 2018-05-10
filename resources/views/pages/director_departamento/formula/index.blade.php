@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Mis datos</h1>
@endsection

@section('breadcrumb')
    <li><a href="{{url('/')}}">Inicio</a></li>
    <li><a href="{{url('alumno')}}">Alumno</a></li>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-primary panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Lista de Sílabos y Fórmulas por Docente
                    </h3>
                    <input type="hidden" value="{{$docentes}}" id="docentes">
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered table-hover" id="docentes_table"
                                   style="font-size: 11px; text-align: center">
                                <thead>
                                <tr>
                                    <th width="50%">Docente</th>
                                    <th width="25%">Revisado</th>
                                    <th width="25%">Completado</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="docente in docentes" style="cursor: pointer"
                                    v-on:click="asignDocente(docente)">
                                    <td style="vertical-align: middle; text-align: center">@{{docente.NombreCompleto}}</td>

                                    <td style="vertical-align: middle; text-align: center">
                                    <span class="label" style="font-size: 9px"
                                          :class="checkIfRevisado(docente.cursos).class">@{{ checkIfRevisado(docente.cursos).text }}</span>
                                    </td>
                                    <td style="vertical-align: middle; text-align: center">
                                    <span class="label" style="font-size: 9px"
                                          :class="checkIfCompletado(docente.cursos).class">@{{ checkIfCompletado(docente.cursos).text }}</span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="text-black">@{{ docente.NombreCompleto }}</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered table-hover" v-if="docente.cursos"
                                           style="font-size: 11px; text-align: center">
                                        <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Silabo</th>
                                            <th>Revisado</th>
                                            <th>Completado</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="curso in docente.cursos" style="cursor: pointer"
                                            v-on:click="asignCurso(curso)">
                                            <td>@{{ curso.datos.Nombre }}</td>
                                            <td>
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.silabo?'label-success':'label-danger'">
                                                 @{{ curso.silabo?'Tiene silabo':'No tiene silabo' }}
                                             </span>
                                            </td>
                                            <td>
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.revisado?'label-success':'label-danger'">
                                                 @{{ curso.revisado?'Revisado':'No revisado' }}
                                             </span>
                                            </td>
                                            <td>
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.completado?'label-success':'label-danger'">
                                                 @{{ curso.completado?'Correcto':'Incorrecto' }}
                                             </span>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('containerclass','aside-in aside-bright')
@section('aside')
    <p class="pad-hor mar-top text-semibold text-main">
        <span class="pull-right badge badge-warning">{{$departamentos->count()}}</span>Departamentos Academicos
    </p>
    <!--Family-->
    <div class="list-group bg-trans">
        @foreach($departamentos as $departamento)
            <a href="{{route('director_departamento.formula', $departamento)}}" class="list-group-item">
                <div class="media-left pos-rel">
                    <img class="img-circle img-xs" src="{{asset('images/square.png')}}" alt="{{$departamento->nombre}}">
                </div>
                <div class="media-body">
                    <p class="mar-no">{{$departamento->nombre}}</p>
                    <small class="text-muted">{{$departamento->facultad->nombre}}</small>
                </div>
            </a>
        @endforeach
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <link href='{{elixir('css/plugins/datatables.css')}}' rel="stylesheet">
    <style>
        .MathJax {
            font-size: 50px !important;
        }
    </style>
@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });
    </script>
    <script src='{{elixir('js/plugins/datatables.js')}}'></script>
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.1/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>
    <script>
        $(document).ready(function () {
            $.niftyNav('collapse');

        });
    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                docentes: [],
                docente: {},
                curso: {}

            },
            created: function () {
                this.docentes = JSON.parse($('#docentes').val());
                $('#docentes').remove();
            },
            ready: function () {
                $('#docentes_table').DataTable();
            },
            methods: {
                checkIfRevisado: function (cursos) {
                    var cont = 0;
                    for (i in cursos) {
                        if (cursos[i].revisado) {
                            cont++;
                        }
                    }

                    if (cont == cursos.length) {
                        return {class: 'label-success', text: 'Revisión completada'};
                    }
                    if (cont == 0) {
                        return {class: 'label-danger', text: 'No revisado'};
                    }
                    return {class: 'label-warning', text: 'Revisión no completada'};
                },
                checkIfCompletado: function (cursos) {
                    var cont = 0;
                    for (i in cursos) {
                        if (cursos[i].completado) {
                            cont++;
                        }
                    }

                    if (cont == cursos.length) {
                        return {class: 'label-success', text: 'Fórmulas correctas'};
                    }
                    if (cont == 0) {
                        return {class: 'label-danger', text: 'Fórmulas incorrectas'};
                    }
                    return {class: 'label-warning', text: 'Parcialmente correctas'};
                },
                asignDocente: function (docente) {
                    this.docente = docente;
                },
                asignCurso: function (curso) {
                    this.curso = curso;
                    var formula = '';
                    var self = this;
                    var variables = '';
                    var tiene_formula = !curso.formula ? '<h4 class="text-danger" v-if="!curso.formula">No ingresó fórmula</h4> </div> </div>' : '';
                    var tiene_silabo = !curso.silabo ? '<h4 class="text-danger" v-if="!curso.silabo">No tiene silabo</h4>' : '';
                    var peso = 0;
                    for (i in curso.formula) {
                        var variable = curso.formula[i];
                        peso = peso + parseFloat(variable.peso);
                        variables = variables + variable.variable + ': ' + variable.descripcion + '<br>';
                        if (i != 0) {
                            formula = formula + ' + ' + variable.peso + '' + variable.variable;
                        }
                        else {
                            formula = formula + variable.peso + '' + variable.variable;
                        }
                    }
                    var nombre_silabo = curso.silabo ? curso.silabo.nombre : 'No tiene';
                    formula = '$PF = $$' + formula + ' \\over ' + peso + '$';
                    bootbox.dialog({
                        message: '<div class="row"> <div class="col-md-8">' +
                        ' <h4 v-if="curso.silabo">Silabo</h4> <object v-if="curso.silabo" id="silabo-container"' +
                        ' data="/res/silabos/' + nombre_silabo + '.pdf" type="application/pdf" width="100%" ' +
                        'height="600px"> </object>' + tiene_silabo +
                        ' </div> <div class="col-md-4"> <h4 v-if="curso.formula">Formula <br><small>Formula ingresada</small></h4> <div style="font-size: 13px"' +
                        '>' + formula + '</div> ' + tiene_formula + variables +
                        '<div class="col-md-12"><div class="form-group"><hr>' +
                        '<label>Comentarios: </label><input type="text" class="form-control" id="comentario">' +
                        '</div> </div>',
                        title: curso.datos.Nombre,
                        size: 'large',
                        buttons: {
                            success: {
                                label: "Correcto!",
                                className: "btn-success",
                                callback: function () {
                                    var comentario = $('#comentario').val();
                                    self.$http.post('/revisionformula', {
                                        curso: self.curso,
                                        completado: true,
                                        comentario: comentario
                                    }).then(function (response) {
                                        self.curso.completado = true;
                                        self.curso.revisado = true;
                                        self.notify('success', 'Completado', 'Formula correcta!');
                                    }).catch(function (response) {
                                        self.notify('warning', 'Completado', 'No se puedo guardar, compruebe su conexión a internet.');
                                    });
                                }
                            },
                            danger: {
                                label: "Incorrecto!",
                                className: "btn-danger",
                                callback: function () {
                                    var comentario = $('#comentario').val();
                                    self.$http.post('/revisionformula', {
                                        curso: self.curso,
                                        completado: false,
                                        comentario: comentario
                                    }).then(function (response) {
                                        self.curso.completado = false;
                                        self.curso.revisado = true;
                                        self.notify('danger', 'Completado', 'Marcado como incorrecto!');
                                    }).catch(function (response) {
                                        self.notify('warning', 'Completado', 'No se puedo guardar, compruebe su conexión a internet.');
                                    });
                                }
                            },
                            main: {
                                label: "Cerrar",
                                className: "btn-primary",
                                callback: function () {

                                }
                            }
                        }
                    });
                    MathJax.Hub.Typeset();
                }
            }
        });
    </script>
@endsection
