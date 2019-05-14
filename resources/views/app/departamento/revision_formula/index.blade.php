@extends('layout.principal')

{{--Titulo--}}
@section('title')
    <h1 class="page-header text-overflow">Validación de fórmulas</h1>
    <p class="text-light">{{$departamento->nombre}}</p>
@endsection

{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-12">
            <div class="panel panel-bordered-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Semestre {{$semestre}}
                    </h3>
                    <input type="hidden" value="{{$docentes}}" id="docentes">
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="text-bold">Departamento académico</label>
                            <select class="form-control" name="departamento_id" id="departamento_id"
                                    v-model="departamento_id">
                                @foreach($departamentos as $departamento)
                                    <option value="{{$departamento->id}}">{{$departamento->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="text-bold">Semestre</label>
                            <select class="form-control" name="semestre" id="semestre"
                                    v-model="semestre_id">
                                @foreach($semestres as $s)
                                    <option value="{{$s->Semestre}}">{{$s->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <a :href="'/departamento/'+departamento_id+'/formula?semestre='+semestre_id"
                               class="btn btn-default">Seleccionar
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Docentes</h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Cursos</h4>
                        </div>
                    </div>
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
                                    <td style="vertical-align: middle; text-align: center">@{{docente.nombre_completo}}</td>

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
                                    <h4 class="text-black">@{{ docente.nombre_completo }}</h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered table-hover" v-if="docente.cursos"
                                           style="font-size: 11px; text-align: center">
                                        <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Sílabo</th>
                                            <th>Revisado</th>
                                            <th>Completado</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="curso in docente.cursos" style="cursor: pointer"
                                            v-on:click="asignCurso(curso)">
                                            <td>@{{ curso.curso.nombre }}</td>
                                            <td v-if="!curso.tiene_competencias">
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.silabo?'label-success':'label-danger'">
                                                 @{{ curso.silabo?'Tiene silabo':'No tiene silabo' }}
                                             </span>
                                            </td>
                                            <td v-if="!curso.tiene_competencias">
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.revisado?'label-success':'label-danger'">
                                                 @{{ curso.revisado?'Revisado':'No revisado' }}
                                             </span>
                                            </td>
                                            <td v-if="!curso.tiene_competencias">
                                             <span class="label" style="font-size: 9px"
                                                   :class="curso.completado?'label-success':'label-danger'">
                                                 @{{ curso.completado?'Validado':'Incorrecto' }}
                                             </span>
                                            </td>
                                            <td v-if="curso.tiene_competencias" colspan="3">
                                                <div class="label label-info">
                                                    Este sílabo tiene un sílabo por competencias, la validación es realizada por la dirección de escuela
                                                </div>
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
{{--Custom Imports--}}
@section('css')
    <style>
        .MathJax {
            font-size: 40px !important;
        }
    </style>
@endsection
@section('js')
    <script type="text/x-mathjax-config">
        MathJax.Hub.Config({
            tex2jax: {inlineMath: [["$","$"],["\\(","\\)"]]}
        });

    </script>
    <script src="{{asset('js/plugins/bootbox.js')}}"></script>
    <script src="/MathJax.js?config=TeX-AMS-MML_HTMLorMML"></script>

    <script>
        $(document).ready(function () {


        });
    </script>
    <script>
        new Vue({
            el: '#app',
            data: {
                docentes: [],
                docente: {},
                curso: {},
                departamento_id: '{{$departamento->id}}',
                semestre_id: '{{$semestre}}'
            },
            created: function () {
                this.docentes = JSON.parse($('#docentes').val());
                $('#docentes').remove();
            },
            ready: function () {
                $('#docentes_table').DataTable({
                    dom: 'frtip',
                    pageLength: 15,
                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.10.9/i18n/Spanish.json",
                    }
                });
            },
            methods: {
                checkIfRevisado: function (cursos) {
                    var cont = 0;
                    for (i in cursos) {
                        if (cursos[i].revisado || cursos[i].tiene_competencias) {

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
                        if (cursos[i].completado || cursos[i].tiene_competencias) {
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
                        message: '<div class="row"> <div class="col-md-7">' +
                        ' <h4 v-if="curso.silabo">Sílabo</h4> <object v-if="curso.silabo" id="silabo-container"' +
                        ' data="/res/silabos/' + nombre_silabo + '.pdf" type="application/pdf" width="100%" ' +
                        'height="600px"> </object>' + tiene_silabo +
                        ' </div> <div class="col-md-5"> <h4 v-if="curso.formula">Fórmula <br><small>Fórmula ingresada</small></h4> <div style="font-size: 13px"' +
                        '>' + formula + '</div> ' + tiene_formula + variables +
                        '<div class="col-md-12"><div class="form-group"><hr>' +
                        '<label>Comentarios: </label><input type="text" class="form-control" id="comentario">' +
                        '</div> </div>',
                        title: curso.curso.nombre,
                        size: 'large',
                        buttons: {
                            success: {
                                label: "Validar",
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
                                label: "Notificar al docente",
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
                                label: "Cancelar",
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
