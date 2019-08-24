@extends('layout.principal')
{{--Titulo--}}
@section('pagetitle','Recursos')
@section('content')
    <div class="row" id="app" data-target="#app">
        <div class="col-md-12">
            <div class="row">
                <div class="panel panel-bordered-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Seleccione Criterios</h3>
                    </div>
                    <div class="panel-body">
                        <div class="col-md-4 form-group">
                            <label for="semestre" class="control-badge">Semestre: </label>
                            <select v-select="semestre" class="form-control" id="semestre"
                                    name="semestre"
                                    v-model="semestre" style="font-size: 12px">
                                <option value="0">Seleccione el semestre...</option>
                                @foreach($semestres as $semestre)
                                    <option value="{{$semestre->Semestre}}">{{$semestre->Semestre}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="facultad" class="control-badge">Facultad</label>
                            <select v-select="facultad" class="form-control" id="facultad"
                                    name="facultad"
                                    v-model="facultad" style="font-size: 12px">
                                <option value="0">Seleccione el facultad...</option>
                                @foreach($facultades as $facultad)
                                    <option value="{{$facultad->id}}">{{$facultad->nombre}}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-2 form-group">
                            <div class="form-group text-center">
                                <br>
                                <a :href="link" class="btn btn-primary btn-labeled fa fa-hand-pointer-o"
                                   id="btn_seleccionar"
                                   data-target="#panel_docentes, #panel_general"
                                   data-toggle="panel-overlay">Seleccionar
                                </a>
                            </div>
                        </div>
                        <div class="col-md-2 form-group">
                            <div class="form-group text-center">
                                <br>
                                <a :href="link+'?pdf=1'" class="btn btn-info btn-labeled fa fa-print"
                                   id="btn_seleccionar"
                                   data-target="#panel_docentes, #panel_general"
                                   data-toggle="panel-overlay">Imprimir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-bordered-primary">
                    <div class="panel-title">
                        <p class="text-bold">Resumen Estadístico (Ingreso de recursos al SGA) -
                            Facultad
                            de {{$facultad->nombre}}</p>
                    </div>
                    <div class="panel panel-body">
                        <div class="col-md-4">
                            <p class="text-uppercase text-bold text-main ">Resumen general:</p>
                            <div class="panel panel-primary panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Resumen legajo</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="media-right">
                                                <span class="text-4x  text-danger text-bold text-center">{{$total_docentes}}</span>
                                                <p class="mar-no text-center">Docentes con carga académica</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table>
                                                <tbody>
                                                <tr>
                                                    <td width="50%">
                                                        <p>
                                                            <span>Docentes que ingresaron su legajo</span>
                                                        </p>
                                                    </td>
                                                    <td width="50%">
                                                        <p>
                                                             <span class="pad-lft text-semibold">
                                                                 <span class="text-lg">{{$total_legajos}}</span>
                                                                 <span class="labellabel-success mar-lft">
                                                                     <i class="pci-caret-up text-success"></i>
                                                                     <smal>{{round(100*$total_legajos/($total_docentes>0?$total_docentes:1))}}
                                                                         %</smal>
                                                                 </span>
                                                             </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <span>Docentes que no ingresaron su legajo</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-lg">{{$total_docentes-$total_legajos}}</span>
                                                                <span class="labellabel-danger mar-lft">
                                                                    <i class="pci-caret-down text-danger"></i>
                                                                    <smal>{{round(100*($total_docentes-$total_legajos)/($total_docentes>0?$total_docentes:1))}}
                                                                        %</smal>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default panel-colorful">
                                <p class="text-semibold text-uppercase text-default text-center">Resumen formulas y
                                    notas</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="media">
                                            <div class="media-right">
                                                <span class="text-4x  text-danger text-bold text-center">{{$total_secciones}}</span>
                                                <p class="mar-no text-center">Secciones aperturadas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <table>
                                                <tbody>
                                                <tr>
                                                    <td width="35%">
                                                        <p>
                                                            <span>Materias con formulas ingresadas</span>
                                                        </p>
                                                    </td>
                                                    <td width="65%">
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-xl">{{$total_formulas_ingresadas}}
                                                                    de {{$total_secciones}}</span>
                                                                <span class="labellabel-danger mar-lft">
                                                                    <i class="pli-calculator text-danger"></i>
                                                                    <smal>{{round(100*$total_formulas_ingresadas/($total_secciones>0?$total_secciones:1))}}
                                                                        %</smal>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p>
                                                            <span>Materias con notas ingresadas</span>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        <p>
                                                            <span class="pad-lft text-semibold">
                                                                <span class="text-xl">{{$total_notas_ingresadas}}
                                                                    de {{$total_secciones}}</span>
                                                                <span class="labellabel-danger mar-lft">
                                                                    <i class="pli-file-clipboard-file-text text-warning"></i>
                                                                    <smal>{{round(100*$total_notas_ingresadas/($total_secciones>0?$total_secciones:1))}}
                                                                        %</smal>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="text-uppercase text-bold text-main ">Legajos ingresados:</p>
                            @foreach($legajos as $nl=>$le)
                                <div class="panel panel-bordered-info">
                                <div class="mar-all">
                                    <p class="text-uppercase text-bold text-main text-center">{{$nl+1}}) Resumen
                                        departamento académico de {{$le->departamento}}</p>
                                    <ul class="list-unstyled">
                                        <li>
                                            <div class="media pad-btm">
                                                <div class="media-left">
                                                    <span class="text-5x tex-mint text-thin text-main text-bold">{{$le->c_legajo}}</span>
                                                </div>
                                                <div class="media-body">
                                                    <p class="mar-no text-dark text-bold ">legajos ingresados de  {{$le->c_docentes}} posibles</p>
                                                </div>
                                                <div class="progress progress-lg">
                                                    <div class="progress-bar progress-bar-{{round(100*($le->c_legajo) / ($le->c_docentes>0?$le->c_docentes:1),2)<=25?'danger':(round(100*($le->c_legajo) / ($le->c_docentes>0?$le->c_docentes:1),2)<=50?'warning':'info')}}"
                                                         style="width: {{round(100*($le->c_legajo) / ($le->c_docentes>0?$le->c_docentes:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*($le->c_legajo) / ($le->c_docentes>0?$le->c_docentes:1),2)}}
                                                                %</span>
                                                    </div>
                                                    <p class="text-center text-bold text-dark mar-no">{{round(100*($le->c_legajo) / ($le->c_docentes>0?$le->c_docentes:1),2)}}
                                                        %</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-8">
                            @php($nf=0)
                            @foreach($formulas as $n=>$fo)
                                @php($nf=$nf+1)
                                <div class="panel panel-bordered-primary">
                                    <div class="mar-all">
                                        <p class="text-uppercase text-bold text-main text-center">{{$nf}})
                                            Resumen
                                            departamento académico de {{$departamentos->find($n)->nombre}}</p>
                                        <ul class="list-unstyled">
                                            <li>
                                                <div class="media pad-btm">
                                                    <div class="media-left">
                                                        <span class="text-3x tex-mint text-thin text-main text-bold">{{$fo->formulas_dep-$fo->formulasni_dep}}</span>
                                                    </div>
                                                    <div class="media-body">
                                                        <p class="mar-no text-dark text-bold ">Fórmulas
                                                            registrados de {{$fo->formulas_dep}}
                                                            posibles</p>
                                                    </div>
                                                    <div class="progress progress-lg">
                                                        <div class="progress-bar progress-bar-{{round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)<=25?'danger':(round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)<=50?'warning':'info')}}"
                                                             style="width: {{round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}
                                                                %</span>
                                                        </div>
                                                        <p class="text-center text-bold text-dark mar-no">{{round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}
                                                            %</p>
                                                    </div>
                                                </div>
                                                <div class="media pad-btm">
                                                    <div class="media-left">
                                                        <span class="text-5x tex-mint text-thin text-main text-bold">{{$fo->formulas_dep-$fo->notasnoi}}</span>
                                                    </div>
                                                    <div class="media-body">
                                                        <p class="mar-no text-dark text-bold ">materias
                                                            tienen notas registradas,
                                                            de {{$fo->formulas_dep}} posibles</p>
                                                    </div>
                                                    <div class="progress progress-lg">
                                                        <div class="progress-bar progress-bar-{{round(100*($fo->formulas_dep-$fo->notasnoi) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)<=25?'danger':(round(100*($fo->formulas_dep-$fo->formulasni_dep) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)<=50?'warning':'info')}}"
                                                             style="width: {{round(100*($fo->formulas_dep-$fo->notasnoi) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}%;">
                                                            <span class="sr-only">{{round(100*($fo->formulas_dep-$fo->notasnoi) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}
                                                                %</span>
                                                        </div>
                                                        <p class="text-center text-bold text-dark mar-no">{{round(100*($fo->formulas_dep-$fo->notasnoi) / ($fo->formulas_dep>0?$fo->formulas_dep:1),2)}}
                                                            %</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script src="{{asset('js/plugins/easypiechart.min.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                facultad: 0,
                semestre: '{{config('settings.semestre')}}'
            },
            ready: function () {
                $('#tab').DataTable();
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                this.iniciarGraficoHorariosModificados();

            },
            methods: {
                iniciarGraficoHorariosModificados: function () {
                    $('#grafico_horarios_modificados').easyPieChart({
                        barColor: '#ffffff',
                        scaleColor: '#037684',
                        trackColor: '#037684',
                        lineCap: 'round',
                        lineWidth: 8,
                        onStep: function (from, to, percent) {
                            $(this.el).find('.pie-value').text(Math.round(percent) + '%');
                        }
                    });
                }
            },
            computed: {
                link: function () {
                    return '/facultad/' + this.facultad + '/recursos/' + this.semestre
                }
            }
        });
    </script>
@endsection