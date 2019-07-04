@extends('layout.principal')
@section('pagetitle', 'Plan de estudios')

{{--Cabecera--}}
@section('title')

    <h1 class="page-header text-overflow">Registrar plan de estudios: {{$escuela->nombre}}</h1>

    <div class="col-lg-12" id="app" data-target="#app">
        <div class="panel">
            <div class="panel-body">
                Porcentaje de ingreso del plan de estudios
                <div class="progress progress-striped active">
                    <div style="width: @{{ plan.porcentaje }}%;"
                         class="progress-bar progress-bar-info">@{{ plan.porcentaje }}%
                    </div>
                </div>
            </div>
            <!-- Bubble Numbers Form Wizard -->
            <div id="demo-step-wz">
                <div class="wz-heading wz-w-label bg-success">
                    <!--Progress bar-->
                    <div class="progress progress-xs">
                        <div style="width: 0%; margin: 0px 12.5%;" class="progress-bar progress-bar-dark"></div>
                    </div>
                    <!--Nav-->
                    <ul class="wz-steps wz-icon-bw wz-nav-off text-lg">
                        <li class="col-xs-1 active">
                            <a data-toggle="tab" href="#demo-step-tab1" aria-expanded="true">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">1</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Datos generales</small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab2">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">2</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Diagnóstico y competencias</small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab3">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">3</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Áreas de formación</small>
                            </a>
                        </li>
                        <li class="col-xs-2">
                            <a data-toggle="tab" href="#demo-step-tab4">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">4</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Organización del Plan de Estudios
                                </small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab5">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">5</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Sumillas
                                </small>
                            </a>
                        </li>
                        <li class="col-xs-2">
                            <a data-toggle="tab" href="#demo-step-tab6">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">6</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Perfil docente, implementación del
                                    currículo
                                </small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab7">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">7</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Graduación y titulación</small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab8">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">8</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Recursos</small>
                            </a>
                        </li>
                        <li class="col-xs-1">
                            <a data-toggle="tab" href="#demo-step-tab9">
					                                <span class="icon-wrap icon-wrap-xs icon-circle bg-dark mar-ver">
					                                    <span class="wz-icon icon-txt text-bold">9</span>
					                                    <i class="wz-icon-done psi-like"></i>
					                                </span>
                                <small class="wz-desc box-block text-semibold">Certificación y evaluación</small>
                            </a>
                        </li>
                    </ul>
                </div>


                <!--Form-->
                <form class="form-horizontal">
                    <input type="hidden" id="ruta_datos"
                           value="{{route('escuela.plan_estudios.update', [$plan->first()->escuela_id,'plan_id'=>$plan->first()->id])}}">
                    <div class="panel-body">
                        <div class="tab-content">

                            <!--First tab-->
                            <div id="demo-step-tab1" class="tab-pane active in">

                                <div class="form-group">
                                    <label class="col-lg-2 control-label"><b>Denominación del plan:</b></label>
                                    <div class="col-lg-3">
                                        <input class="form-control z-depth-1" v-model="plan.denominacion">
                                    </div>
                                    <label class="col-lg-1 control-label"><b>Código:</b></label>
                                    <div class="col-lg-2">
                                        <input class="form-control z-depth-1" v-model="plan.codigo" cols="20"
                                               rows="5" disabled>
                                    </div>
                                    <div class="col-lg-4">
                                        <input class="form-control z-depth-1" value="{{$escuela->nombre}}" disabled>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-2 control-label"><b>Resoluciones de
                                                aprobación:</b></label>
                                        <div class="col-lg-4">
                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                    v-on:click="agregarResolucion" type="button">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" v-for="resolucion in plan.resoluciones"
                                         style="padding-top: 5px">
                                        <div class="col-md-5 col-md-offset-3">
                                            <input type="text" placeholder="Ingrese resolución"
                                                   v-model="resolucion.descripcion"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                    v-on:click.prevent="plan.resoluciones.$remove(resolucion)">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                    <br>
                                    <label class="col-lg-2 control-label"><b>Resolución de Consejo de
                                            Facultad:</b></label>
                                    <div class="col-lg-4">
                                        <input class="form-control z-depth-1" v-model="plan.resolucion_aprobacion"
                                               cols="20"
                                               rows="5">
                                    </div>
                                    <label class="col-lg-2 control-label"><b>Año de creación:</b></label>
                                    <div class="col-lg-4">
                                        <input type="number" class="form-control z-depth-1" v-model="plan.creacion"
                                               cols="20" rows="5">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <table class="table table-bordered table-condensed" style="font-size: 13px;
                                     width: 90%" align="center">
                                        <thead>
                                        <tr>
                                            <th class="text-center bg-gray" colspan="4">Control de documentos</th>
                                        </tr>
                                        <tr>
                                            <th width="12%">Acción</th>
                                            <th>Cargo</th>
                                            <th>Nombre</th>
                                            <th width="13%">Fecha</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="controldocumento in plan.controldocumentos">
                                            <td>
                                                @{{ controldocumento.accion }}</td>
                                            <td><input type="text" class="form-control"
                                                       v-model="controldocumento.cargo"></td>
                                            <td><input type="text" class="form-control"
                                                       v-model="controldocumento.nombre"></td>
                                            <td><input type="date" class="form-control"
                                                       v-model="controldocumento.fecha"></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-condensed" style="font-size: 13px;
                                     width: 90%" align="center">
                                        <thead>
                                        <tr>
                                            <th class="text-center bg-gray" colspan="6">Control de cambios
                                                <button class="btn btn-xs btn-primary fa fa-plus"
                                                        v-on:click="agregarCambio" type="button">
                                                </button>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th width="8%">Versión</th>
                                            <th>Aprobó</th>
                                            <th width="12%">Fecha de aprobación</th>
                                            <th>Descripción del cambio</th>
                                            <th>Instrumento aprobatorio</th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="controlcambio in plan.controlcambios">
                                            <td><input type="text" class="form-control"
                                                       v-model="controlcambio.version">
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       v-model="controlcambio.aprobo">
                                            </td>
                                            <td><input type="date" class="form-control"
                                                       v-model="controlcambio.fecha_aprobacion"></td>
                                            <td><input type="text" class="form-control"
                                                       v-model="controlcambio.descripcion"></td>
                                            <td><input type="text" class="form-control"
                                                       v-model="controlcambio.instrumento"></td>
                                            <td>
                                                <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                        v-on:click.prevent="plan.controlcambios.$remove(controlcambio)">
                                                    Eliminar
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-condensed" style="font-size: 13px;
                                     width: 90%" align="center">
                                        <thead>
                                        <tr>
                                            <th class="text-center bg-gray" colspan="4">Comisión de Plan de Estudios
                                                Actualizado
                                                <button class="btn btn-xs btn-primary fa fa-plus"
                                                        v-on:click="agregarMiembro" type="button">
                                                </button>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Cargo</th>
                                            <th>Nombre</th>
                                            <th>Vinculación</th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="comision in plan.comisionactualizacion">
                                            <td><input type="text" class="form-control" v-model="comision.cargo">
                                            </td>
                                            <td><input type="text" class="form-control" v-model="comision.nombre">
                                            </td>
                                            <td><input type="text" class="form-control"
                                                       v-model="comision.vinculacion"></td>
                                            <td>
                                                <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                        v-on:click.prevent="plan.comisionactualizacion.$remove(comision)">
                                                    Eliminar
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-2 control-label"><b>(1.2.) Bases legales:</b></label>
                                        <div class="col-lg-4">
                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                    v-on:click="agregarBaseLegal" type="button">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" v-for="baselegal in plan.baseslegales"
                                         style="padding-top: 5px">
                                        <div class="col-md-5 col-md-offset-3">
                                            <input type="text" placeholder="Ingrese base legal"
                                                   v-model="baselegal.nombre"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                    v-on:click.prevent="plan.baseslegales.$remove(baselegal)">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-lg-2 control-label"><b>(1.4.) Misión de la facultad</b></label>
                                    <div class="col-lg-4">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.mision.descripcion_mision"
                                                  cols="20"
                                                  rows="5" required></textarea>
                                    </div>
                                    <label class="col-lg-2 control-label"><b>(1.4.) Visión de la facultad</b></label>
                                    <div class="col-lg-4">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.vision.descripcion_vision"
                                                  cols="20"
                                                  rows="5" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-lg-2 control-label"><b>(1.5.) Justificación de actualización
                                            del plan de estudios</b></label>
                                    <div class="col-lg-4">
                                        <textarea class="form-control z-depth-1" v-model="plan.justificacion"
                                                  cols="20"
                                                  rows="5" required></textarea>
                                    </div>
                                    <label class="col-lg-2 control-label"><b>(3.3.) Fundamentacion de la
                                            Carrera</b></label>
                                    <div class="col-lg-4">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.fundamentacion_carrera"
                                                  cols="20"
                                                  rows="5" required></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-2 control-label"><b>(3.4.) Objetivos educacionales de la
                                                formación profesional :</b></label>
                                        <div class="col-lg-4">
                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                    v-on:click="agregarObjetivo" type="button">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" v-for="objetivo in plan.objetivos" style="padding-top: 5px">
                                        <div class="col-md-5 col-md-offset-3">
                                            <input type="text" placeholder="Ingrese objetivo"
                                                   v-model="objetivo.descripcion"
                                                   class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                    v-on:click.prevent="plan.objetivos.$remove(objetivo)">Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--Second tab-->
                            <div id="demo-step-tab2" class="tab-pane fade">
                                <b>(2.1.) Agregar diagnóstico de la carrera profesional</b>
                                <button class="btn btn-xs btn-primary fa fa-plus"
                                        v-on:click="agregarFoda" type="button">
                                </button>
                                <div class="form-group" v-for="foda in plan.diagnosticocarrera">
                                    <table class="table table-bordered table-condensed" style="font-size: 13px;
                                    width: 85%;" align="center">
                                        <thead>
                                        <tr>
                                            <th class="text-left" colspan="2">
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" v-model="foda.titulo"
                                                           placeholder="Ingrese título">
                                                </div>
                                                <div class="col-lg-2">
                                                    <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                            v-on:click.prevent="plan.diagnosticocarrera.$remove(foda)">
                                                        Eliminar
                                                    </button>
                                                </div>
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><b>Fortalezas</b></td>
                                            <td><b>Debilidades</b></td>
                                        </tr>
                                        <tr>
                                            <td><textarea type="text" class="form-control" v-model="foda.fortalezas"
                                                          placeholder="Ingrese fortalezas">
                                                </textarea></td>
                                            <td><textarea type="text" class="form-control"
                                                          v-model="foda.debilidades"
                                                          placeholder="Ingrese debilidades">
                                                </textarea></td>
                                        </tr>
                                        <tr>
                                            <td><b>Oportunidades</b></td>
                                            <td><b>Amenazas</b></td>
                                        </tr>
                                        <tr>
                                            <td><textarea type="text" class="form-control"
                                                          v-model="foda.oportunidades"
                                                          placeholder="Ingrese oportunidades">
                                                </textarea></td>
                                            <td><textarea type="text" class="form-control" v-model="foda.amenazas"
                                                          placeholder="Ingrese amenazas">
                                                </textarea></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <label class="col-lg-2 control-label"><b>Información complementaria</b></label>
                                    <div class="col-lg-4">
                                        <textarea class="form-control z-depth-1" v-model="foda.info_complementaria"
                                                  cols="20"
                                                  rows="5" required></textarea>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>(3.5.1.) Competencias
                                                Académicas:</b></label>
                                        <div class="col-lg-4">
                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                    v-on:click="agregarCompetenciaAcademica" type="button">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" v-for="competenciaacademica in plan.competenciasacademicas"
                                         style="padding-top: 5px">
                                        <div class="col-md-5 col-md-offset-3">
                                            <textarea type="text" placeholder="Ingrese competencia académica"
                                                      v-model="competenciaacademica.descripcion"
                                                      class="form-control"></textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                    v-on:click.prevent="plan.competenciasacademicas.$remove(competenciaacademica)">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>(3.5.2.) Requisitos de postulación e
                                                ingreso:</b></label>
                                        <div class="col-lg-6">
                                        <textarea class="form-control z-depth-1" v-model="plan.requisitos_ingreso"
                                                  cols="20" rows="10" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group">
                                    <table class="table table-bordered table-condensed" style="font-size: 13px;
                                    width: 85%;" align="center">
                                        <thead>
                                        <tr class="bg-gray">
                                            <th>(6.) Áreas de Formación
                                                <button class="btn btn-xs btn-primary fa fa-plus"
                                                        v-on:click="agregarArea" type="button">
                                                </button>
                                            </th>
                                            <th>Competencias Específicas</th>
                                            <th>Unidades de Competencia</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <tr v-for="areadesempenio in plan.areasdesempenio">
                                            <td>
                                                <div class="input-group mar-btm">
                                                    <input type="text" v-model="areadesempenio.descripcion"
                                                           class="form-control"
                                                           placeholder="Ingrese área de formación">
                                                    <span class="input-group-btn">
                                                          <button class="btn btn-xs btn-danger btn-icon fa fa-remove"
                                                                  v-on:click.prevent="plan.areasdesempenio.$remove(areadesempenio)">
                                                    </button>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <button class="btn btn-xs btn-primary fa fa-plus"
                                                        v-on:click="agregarEspecifica(areadesempenio)"
                                                        type="button">
                                                </button>
                                                <div class="input-group mar-btm"
                                                     v-for="(index,competenciaespecifica) in areadesempenio.competenciasespecificas">

                                                    <textarea type="text" v-model="competenciaespecifica.descripcion"
                                                              class="form-control"
                                                              placeholder="Ingrese competencia específica"></textarea>
                                                    <span class="input-group-btn">
                                                    <button class="btn btn-xs btn-danger btn-icon fa fa-remove"
                                                            v-on:click.prevent="areadesempenio.competenciasespecificas.$remove(competenciaespecifica)">
                                                    </button>
                                            </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div v-for="competenciaespecifica in areadesempenio.competenciasespecificas">
                                                    <button class="btn btn-xs btn-primary fa fa-plus"
                                                            v-on:click="agregarUnidadCompetenciaEspecifica(competenciaespecifica)"
                                                            type="button">
                                                    </button>
                                                    <div v-for="unidadcompetencia in competenciaespecifica.unidadescompetenciasespecificas">
                                                        <div class="input-group mar-btm">
                                                            <input type="text" class="form-control"
                                                                   v-model="unidadcompetencia.codigo"
                                                                   placeholder="Ingrese código de la unidad de competencia">
                                                            <textarea type="text"
                                                                      placeholder="Ingrese unidad de competencia"
                                                                      v-model="unidadcompetencia.descripcion"
                                                                      class="form-control"></textarea>
                                                            <span class="input-group-btn">
                                                                <button class="btn btn-xs btn-danger btn-icon fa fa-remove"
                                                                        v-on:click.prevent="competenciaespecifica.unidadescompetenciasespecificas.$remove(unidadcompetencia)">
                                                            </button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!--Third tab-->
                            <div id="demo-step-tab3" class="tab-pane">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-11">
                                            <table class="table table-responsive table-bordered" align="center">
                                                <thead>
                                                <tr class="bg-gray">
                                                    <th width="10%">Competencias</th>
                                                    <th width="10%">Unidades de competencia</th>
                                                    <th width="15%">Asignaturas</th>
                                                    <th width="3%">Ciclo</th>
                                                    <th width="20%">Capacidades</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr v-for="curso in plan.cursos | orderBy 'ciclo.Numero'">
                                                    <td>
                                                        <div class="form-group">
                                                            <select v-model="curso.valorcompetencia" id=""
                                                                    v-on:change="obtenerUnidades(curso)"
                                                                    class="form-control">
                                                                <option v-for="competencia in plan.competencias"
                                                                        value="@{{ competencia.id }}"
                                                                >@{{ competencia.nombre }}</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <select v-model="curso.unidad_competencia_id" id=""
                                                                    class="form-control">
                                                                <option v-for="unidadcompetencia in curso.unidadescompetencias"
                                                                        :value="unidadcompetencia.id">@{{ unidadcompetencia.codigo }}</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @{{ curso.Nombre }}
                                                    </td>
                                                    <td>
                                                        @{{ curso.Ciclo }}
                                                    </td>

                                                    <td>
                                                        <div class="form-group">
                                                            <button class="btn btn-xs btn-info fa fa-plus"
                                                                    v-on:click="agregarCapacidad(curso)"
                                                                    type="button">
                                                            </button>
                                                        </div>
                                                        <div v-for="capacidad in curso.capacidades">
                                                            <textarea class="form-control z-depth-1" cols="20"
                                                                      type="text" rows="5"
                                                                      v-model="capacidad.nombre"></textarea>

                                                            <button class="btn btn-xs btn-danger fa fa-remove"
                                                                    v-on:click.prevent="curso.capacidades.$remove(capacidad)">
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--Fourth tab-->
                            <div id="demo-step-tab4" class="tab-pane">
                                <div class="row">
                                    <div class="col-md-12 table-responsive"><b>(7.2.)</b>
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-gray">
                                                <th width="10%" rowspan="2">Código</th>
                                                <th width="10%" rowspan="2">Asignatura</th>
                                                <th width="2%" rowspan="2" style="height: 130px !important;"><p
                                                            style="transform: rotate(270deg);">Créditos</p></th>
                                                <th width="20%" colspan="4">Horas</th>
                                                <th rowspan="2"><p style="transform: rotate(270deg);">Tipo</p></th>
                                                <th rowspan="2"><p style="transform: rotate(270deg);">Ciclo</p></th>
                                                <th width="20%" rowspan="2"><p>Áreas de formación</p></th>
                                                <th width="20%" colspan="4">Componente</th>
                                                <th width="20%" rowspan="2">Requisito</th>

                                            </tr>
                                            <tr class="bg-gray">
                                                <th width="2%"
                                                    style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Teoría</p></th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Práctica</p></th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Virtual</p></th>
                                                <th style="height: 150px; vertical-align: middle!important;"><p
                                                            style="transform: rotate(270deg);">Total Horas</p></th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Investigación</p>
                                                </th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Ciudadanía</p></th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Responsabilidad
                                                        social</p></th>
                                                <th style="height: 150px; vertical-align: middle !important;"><p
                                                            style="transform: rotate(270deg);">Experiencia pre
                                                        profesional</p></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="curso in plan.cursos  | orderBy 'ciclo.Numero'">
                                                <td>
                                                    @{{ curso.Curso }}
                                                </td>
                                                <td>
                                                    @{{ curso.Nombre }}
                                                </td>
                                                <td>
                                                    @{{ curso.NumeroCreditos }}
                                                </td>
                                                <td>
                                                    @{{ curso.HorasTeoria }}
                                                </td>
                                                <td>
                                                    @{{ curso.HorasPractica }}
                                                </td>
                                                <td>
                                                    0
                                                </td>
                                                <td>
                                                    @{{ curso.HorasReales }}
                                                </td>
                                                <td>
                                                    @{{ curso.TipoCurso }}
                                                </td>
                                                <td>
                                                    <div v-if="curso.cicloinicial=='E' && curso.TipoCurso=='E'">
                                                        <select v-model="curso.Ciclo" id="">
                                                            <option value="I">I</option>
                                                            <option value="II">II</option>
                                                            <option value="III">III</option>
                                                            <option value="IV">IV</option>
                                                            <option value="V">V</option>
                                                            <option value="VI">VI</option>
                                                            <option value="VII">VII</option>
                                                            <option value="VIII">VIII</option>
                                                            <option value="IX">IX</option>
                                                            <option value="X">X</option>
                                                            <option value="XI">XI</option>
                                                            <option value="XII">XII</option>
                                                        </select>
                                                    </div>
                                                    <div v-else>
                                                        @{{ curso.Ciclo }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <select v-model="curso.curso_area_formativa_id" id="">
                                                        <option :value="area.id" v-for="area in plan.areaformativa">
                                                            @{{ area.nombre }}
                                                        </option>
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="radio" :name="'curso'+curso.id"
                                                           v-model="curso.componente"
                                                           value="investigacion">
                                                </td>
                                                <td>
                                                    <input type="radio" :name="'curso'+curso.id"
                                                           v-model="curso.componente"
                                                           value="ciudadania">
                                                </td>
                                                <td>
                                                    <input type="radio" :name="'curso'+curso.id"
                                                           v-model="curso.componente"
                                                           value="responsabilidad">
                                                </td>
                                                <td>
                                                    <input type="radio" :name="'curso'+curso.id"
                                                           v-model="curso.componente"
                                                           value="experienciapre">
                                                </td>
                                                <td>
                                                    <template v-for="prerequisito in curso.prerequisitos">
                                                        @{{ prerequisito.CursoPre }}
                                                    </template>
                                                </td>

                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!--five tab-->
                            <div id="demo-step-tab5" class="tab-pane">
                                <div class="row">
                                    <div class="col-md-12 table-responsive"><b>(7.6.)</b>
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-gray">
                                                <th width="7%">Código</th>
                                                <th width="18%">Asignatura</th>
                                                <th width="55%">Resumen de la sumilla</th>
                                                <th width="20%">Problemas que resuelve</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="curso in plan.cursos | orderBy 'ciclo.Numero'">
                                                <td>@{{ curso.Curso }}</td>
                                                <td>@{{ curso.Nombre }}</td>
                                                <td>
                                                    <textarea v-model="curso.resumen" cols="70" rows="4"></textarea>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <button class="btn btn-xs btn-info fa fa-plus"
                                                                v-on:click="agregarProblema(curso)" type="button">
                                                        </button>
                                                    </div>
                                                    <div v-for="problema in curso.problemas">
                                                        <input class="form-control z-depth-1" cols="20"
                                                               type="text" rows="5"
                                                               v-model="problema.descripcion">

                                                        <button class="btn btn-xs btn-danger fa fa-remove"
                                                                v-on:click.prevent="curso.problemas.$remove(problema)">
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!--six tab-->
                            <div id="demo-step-tab6" class="tab-pane">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>(8.) Perfil docente:</b></label>
                                        <div class="col-lg-4">
                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                    v-on:click="agregarPerfilDocente" type="button">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" v-for="perfil in plan.perfildocente" style="padding-top: 5px">
                                        <div class="col-md-5 col-md-offset-3">
                                            <textarea type="text" placeholder="Ingrese perfil docente"
                                                      v-model="perfil.descripcion"
                                                      class="form-control"></textarea>
                                        </div>
                                        <div class="col-md-4">
                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                    v-on:click.prevent="plan.perfildocente.$remove(perfil)">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>(10.1.) Lineamientos metodológicos de
                                                enseñanza
                                                y aprendizaje:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.lineamientos_metodologicos"
                                                  cols="70" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>(10.2.1.) Agregar Líneas de
                                                Investigación:</b></label>

                                        <button class="btn btn-xs btn-info fa fa-plus"
                                                v-on:click="agregarLineaInvestigacion" type="button">
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-gray">
                                                <th>Línea</th>
                                                <th>Definición</th>
                                                <th>Objetivos</th>
                                                <th>Eliminar</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="lineainvestigacion in plan.lineasinvestigacion">
                                                <td>
                                                    <input class="form-control z-depth-1" cols="20" type="text"
                                                           rows="5"
                                                           v-model="lineainvestigacion.linea"
                                                           placeholder="Ingrese linea de investigación">
                                                </td>
                                                <td>
                                            <textarea class="form-control z-depth-1" cols="20" type="text" rows="5"
                                                      v-model="lineainvestigacion.definicion"></textarea>
                                                </td>
                                                <td>
                                             <textarea class="form-control z-depth-1" cols="20" type="text" rows="5"
                                                       v-model="lineainvestigacion.objetivos"></textarea>
                                                </td>
                                                <td>
                                                    <button class="btn btn-xs btn-danger fa fa-remove"
                                                            v-on:click.prevent="plan.lineasinvestigacion.$remove(lineainvestigacion)">
                                                    </button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!--seven tab-->
                            <div id="demo-step-tab7" class="tab-pane">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (10.2.2.) Vínculo del proceso de enseñanza-aprendizaje con la
                                                investigación
                                                formativa:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.vinculo_ense_apren"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (10.3.) Practicas pre profesionales:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1" v-model="plan.practicas_pre"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (10.4.) Vínculo del proceso de formativo con la responsabilidad
                                                social:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.vinculo_formativo"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <label class="col-lg-3 control-label"><b>(11.) Graduación y titulación</b></label>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (11.1.) Evaluación de fin de carrera:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.eval_fin_carrera"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (11.2.) Requisitos de egreso:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.requisitos_egreso"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (11.3.) Requisitos para obtener el grado de bachiller:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.requisitos_bachiller"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <label class="col-lg-3 control-label"><b>
                                                (11.4.) Requisitos para la titulación:</b></label>
                                        <div class="col-lg-7">
                                        <textarea class="form-control z-depth-1"
                                                  v-model="plan.requisitos_titulo"
                                                  cols="40" rows="15" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--eight tab-->
                            <div id="demo-step-tab8" class="tab-pane">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-gray">
                                                <th class="text-center" colspan="6"><b>(12.1.) Personal directivo</b>
                                                    <button class="btn btn-xs btn-primary fa fa-plus"
                                                            v-on:click="agregarPersonalDirectivo" type="button">
                                                    </button>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Cargo</th>
                                                <th>Nombres y apellidos</th>
                                                <th>Último grado</th>
                                                <th>Condición en el cargo</th>
                                                <th>Período de vigencia</th>
                                                <th>Eliminar</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="personal in plan.personaldirectivo">
                                                <td>
                                                    <select v-model="personal.cargo" class="form-control">
                                                        <option value="DECANO">DECANO</option>
                                                        <option value="DIRECTOR DE DEPARTAMENTO ACADÉMICO">DIR.
                                                            DEPARTAMENTO ACADÉMICO
                                                        </option>
                                                        <option value="DIRECTOR DE ESCUELA">DIR. DE ESCUELA
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select v-select="personal.nombre_completo"
                                                            class="form-control" style="width: 100%;">
                                                        <option v-for="trabajador in plan.docentes"
                                                                value="@{{ trabajador.NombreCompleto }}">
                                                            @{{ trabajador.NombreCompleto }}</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select v-model="personal.ultimo_grado" class="form-control">
                                                        <option value="BACHILLER">BACHILLER</option>
                                                        <option value="MAGISTER">MAGISTER</option>
                                                        <option value="DOCTOR">DOCTOR</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select v-model="personal.condicion_cargo" class="form-control">
                                                        <option value="TITULAR">TITULAR</option>
                                                        <option value="ENCARGADO">ENCARGADO</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    F.I.: <input type="date" v-model="personal.fecha_inicio"
                                                                 class="form-control">
                                                    F.T.: <input type="date" v-model="personal.fecha_termino"
                                                                 class="form-control">
                                                </td>
                                                <td>
                                                    <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                            v-on:click.prevent="plan.personaldirectivo.$remove(personal)">
                                                        Eliminar
                                                    </button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="row">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr class="bg-gray">
                                                        <th class="text-center" colspan="5">
                                                            (12.1.2.) Docentes Nombrados
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarDocentesNombrados"
                                                                    type="button">
                                                            </button>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>N°</th>
                                                        <th>Apellidos y nombres</th>
                                                        <th>Grado académico</th>
                                                        <th>Título profesional</th>
                                                        <th>Especialidad</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(index,nombrado) in plan.nombrados">
                                                        <td>@{{ index+1 }}</td>
                                                        <td>
                                                            <select v-select="nombrado.Trabajador"
                                                                    class="form-control" style="width: 100%;">
                                                                <option v-for="docentenombrado in plan.docentesnombrados"
                                                                        :value="docentenombrado.Trabajador">@{{ docentenombrado.NombreCompleto }}</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            @{{ buscarGradoNombrado(nombrado.Trabajador) }}
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="nombrado.pivot.titulo"
                                                                   class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="nombrado.pivot.especialidad"
                                                                   class="form-control">
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr class="bg-gray">
                                                        <th class="text-center" colspan="5">
                                                            (12.1.2.) Docentes Contratados
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarDocentesContratados"
                                                                    type="button">
                                                            </button>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>N°</th>
                                                        <th>Apellidos y nombres</th>
                                                        <th>Grado académico</th>
                                                        <th>Título profesional</th>
                                                        <th>Especialidad</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(index,contratado) in plan.contratados">
                                                        <td>@{{ index+1 }}</td>
                                                        <td>
                                                            <select v-select="contratado.Trabajador"
                                                                    class="form-control" style="width: 100%;">
                                                                <option v-for="docentecontratado in plan.docentescontratados"
                                                                        :value="docentecontratado.Trabajador">@{{ docentecontratado.NombreCompleto }}</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            @{{ buscarGradoContratado(contratado.Trabajador) }}
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="contratado.pivot.titulo"
                                                                   class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                   v-model="contratado.pivot.especialidad"
                                                                   class="form-control">
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="row">
                                                <label class="col-lg-6 control-label"><b>
                                                        (12.2.) AGREGAR INFRAESTRUCTURA:</b></label>
                                                <button class="btn btn-xs btn-info fa fa-plus"
                                                        v-on:click="agregarTipoAmbiente" type="button">
                                                </button>
                                            </div>
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered"
                                                       v-for="ambiente in plan.tipo_ambiente">
                                                    <thead>
                                                    <tr class="bg-gray">
                                                        <th colspan="5">
                                                            <input type="text" v-model="ambiente.descripcion"
                                                                   placeholder="Ingrese ambiente"
                                                                   class="form-control">
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarInfraestructura(ambiente)"
                                                                    type="button">
                                                            </button>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>Cantidad</th>
                                                        <th>Capacidad</th>
                                                        <th>Mobiliario</th>
                                                        <th>Equipamiento</th>
                                                        <th></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="infra in ambiente.infraestructura">
                                                        <td>
                                                            <input type="text" v-model="infra.cantidad"
                                                                   placeholder="ingrese cantidad"
                                                                   class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="infra.capacidad"
                                                                   class="form-control"
                                                                   placeholder="Ingrese capacidad">
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarMobiliario(infra)"
                                                                    type="button">
                                                            </button>
                                                            <div v-for="mobi in infra.mobiliario">
                                                                <input type="text" v-model="mobi.descripcion"
                                                                       class="form-control">

                                                            </div>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarEquipamiento(infra)"
                                                                    type="button">
                                                            </button>
                                                            <div v-for="equi in infra.equipamiento">
                                                                <input type="text" v-model="equi.descripcion"
                                                                       class="form-control">
                                                            </div>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr class="bg-gray">
                                                        <th class="text-center" colspan="3">
                                                            (12.2.6.) Recursos didácticos
                                                            <button class="btn btn-xs btn-primary fa fa-plus"
                                                                    v-on:click="agregarRecursoDidactico"
                                                                    type="button">
                                                            </button>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>Cantidad</th>
                                                        <th>Descripción</th>
                                                        <th>Eliminar</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="recurso in plan.recursosdidacticos">
                                                        <td>
                                                            <input type="text" v-model="recurso.cantidad"
                                                                   class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="recurso.descripcion"
                                                                   class="form-control">
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                                    v-on:click.prevent="plan.recursosdidacticos.$remove(recurso)">
                                                                Eliminar
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--nine tab-->
                            <div id="demo-step-tab9" class="tab-pane">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr class="bg-gray">
                                                <th class="text-center" colspan="6">
                                                    (13.1.) Implementación de la Certificación progresiva
                                                    <button class="btn btn-xs btn-primary fa fa-plus"
                                                            v-on:click="agregarCertificacionProgresiva"
                                                            type="button">
                                                    </button>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th width="1%">N°</th>
                                                <th>Requisitos mínimos</th>
                                                <th>Denominación de la certificación</th>
                                                <th>Período de evaluación</th>
                                                <th>Unidad académica responsable</th>
                                                <th>Eliminar</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(index,certificacion) in plan.certificaciones">
                                                <td>@{{ index+1 }}</td>
                                                <td>
                                                    <textarea type="text" v-model="certificacion.requisitos"
                                                              class="form-control"></textarea>
                                                </td>
                                                <td>
                                                    <input type="text"
                                                           v-model="certificacion.denominacioncertificado"
                                                           class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" v-model="certificacion.periodoevaluacion"
                                                           class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" v-model="certificacion.unidadresponsable"
                                                           class="form-control">
                                                </td>
                                                <td>
                                                    <button class="btn btn-xs btn-danger btn-labeled fa fa-remove"
                                                            v-on:click.prevent="plan.certificaciones.$remove(certificacion)">
                                                        Eliminar
                                                    </button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="row">
                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                    <tr class="bg-gray">
                                                        <th class="text-center" colspan="12">
                                                            (14.1.) Evaluación de la Coherencia de competencias
                                                            genéricas
                                                            y específicas con el plan de estudios
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-gray">
                                                        <th width="5%" rowspan="3">Ciclo</th>
                                                        <th width="20%" rowspan="3">Asignatura</th>
                                                        <th rowspan="2" colspan="6">Competencias genéricas</th>
                                                        <th :colspan="contarespecificas()">
                                                            Competencias específicas
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-gray">
                                                        <th v-for="desempenio in plan.areasdesempenio"
                                                            :colspan="desempenio.competenciasespecificas.length">
                                                            @{{ desempenio.descripcion }}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th v-for="(index,generica) in plan.competenciasgenericas">
                                                            @{{ index+1 }}
                                                        </th>
                                                        <template
                                                                v-for="(numarea,desempenio) in plan.areasdesempenio">
                                                            <th v-for="(numcompetencia,competencia) in desempenio.competenciasespecificas">
                                                                @{{ obtenerNumero(numarea,numcompetencia) }}
                                                            </th>
                                                        </template>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(numcurso,curso) in plan.cursos | orderBy 'ciclo.Numero'">
                                                        <td>@{{ curso.Ciclo }}</td>
                                                        <td>@{{ curso.Nombre }}</td>
                                                        <td v-for="(index,generica) in plan.competenciasgenericas">
                                                            <input type="number" style="width: 48px !important;"
                                                                   class="form-control" min="0" max="3"
                                                                   v-model="plan.evaluacionescoherenciagenericas[curso.id][generica.id].calificacion">
                                                        </td>
                                                        <template v-if="plan.areasdesempenio"
                                                                  v-for="(numarea,desempenio) in plan.areasdesempenio">
                                                            <td v-if="desempenio.competenciasespecificas"
                                                                v-for="(numcompetencia,especifica) in desempenio.competenciasespecificas">
                                                                <input type="number" style="width: 48px !important;"
                                                                       name="numero" min="0" max="3"
                                                                       class="form-control"
                                                                       v-if="plan.evaluacionescoherenciaespecificas[curso.id] && plan.evaluacionescoherenciaespecificas[curso.id][especifica.id]"
                                                                       v-model="plan.evaluacionescoherenciaespecificas[curso.id][especifica.id].calificacion">
                                                            </td>
                                                        </template>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--Footer button-->
                        <div class="panel-footer text-right">
                            <div class="box-inline">
                                <button type="button" class="previous btn btn-info disabled">Anterior</button>
                                <button type="button" class="next btn btn-info">Siguiente</button>
                                <button type="button" @click="guardarPlan" class="finish btn btn-info"
                                        disabled=""
                                        style="display: none;">
                                    Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--===================================================-->
            <!-- End Bubble Numbers Form Wizard -->
            <div class="panel text-center">
                <button type="button" @click="guardarPlan" class="btn btn-info">
                    Guardar
                </button>
            </div>
        </div>
    </div>

@endsection
@section('css')
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="/js/plugins/wizard_components.js"></script>
    <script src="/js/plugins/lodash.js"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>

    <script>
        new Vue({
            el: '#app',
            data: {
                plan: {
                    denominacion: '',
                    codigo: '',
                    resoluciones: [],
                    fundamentacion_carrera: '',
                    controlcambios: [],
                    comisionactualizacion: [],
                    baseslegales: [],
                    justificacion: '',
                    diagnosticocarrera: [],
                    competenciasacademicas: [],
                    requisitos_bachiller: '',
                    requisitos_egreso: '',
                    requisitos_ingreso: '',
                    requisitos_titulo: '',
                    resolucion_aprobacion: '',
                    competenciasgenericas: [],
                    areasdesempenio: [],
                    cursos: [],
                    competencias: [],
                    ciclo: '',
                    perfildocente: [],
                    lineamientos_metodologicos: '',
                    lineasinvestigacion: [],
                    vinculo_ense_apren: '',
                    vinculo_formativo: '',
                    practicas_pre: '',
                    eval_fin_carrera: '',
                    titulacion: '',
                    personaldirectivo: [],
                    docentesnombrados: [],
                    docentescontratados: [],
                    nombrados: [],
                    contratados: [],
                    recursosdidacticos: [],
                    certificaciones: [],
                    evaluacionescoherenciagenericas: [],
                    evaluacionescoherenciaespecificas: [],
                    mision: {id: 0, descripcion_mision: ''},
                    vision: {id: 0, descripcion_vision: ''},
                    controldocumentos: [{cargo: '', nombre: '', fecha: ''}],
                    objetivos: [],
                    porcentaje: '',
                    escuela:'',
                    creacion:'',
                    porcentaje:'',
                },
            },
            ready: function () {
                this.obtenerPlan();
                $("#app").niftyOverlay();
            },
            methods: {

                obtenerPlan: function () {
                    $("#app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.get('/escuela/{{$escuela->id}}/cargarplan')
                        .then(function (response) {
                            this.plan = response.data.plan;
                            $("#app").niftyOverlay('hide');
                            this.cargando = false;
                            this.notify('success', 'Se cargaron los datos correctamente', '');
                        }).catch(function (response) {
                        this.notify('danger', 'No se cargó el plan', '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                guardarPlan: function () {
                    var ruta = $("#ruta_datos").val();
                    $("#app").niftyOverlay('show');
                    this.cargando = true;
                    this.$http.patch(ruta, {
                        plan: this.plan
                    }).then(function (response) {
                        $("#app").niftyOverlay('hide');
                        this.cargando = false;
                        this.notify('success', 'Completado', '');
                        this.obtenerPlan();
                    }).catch(function (response) {
                        this.notify('danger', response.data.mensaje, '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                obtenerUnidades: function (curso) {
                    this.$http.get('/plan/' + this.plan.id + '/cargarunidades/', {competencia: curso.valorcompetencia})
                        .then(function (response) {
                            curso.unidadescompetencias = response.data.unidadescompetencias;
                            $("#app").niftyOverlay('hide');
                            this.notify('success', 'Se cargaron las unidades', '');
                        }).catch(function (response) {
                        this.notify('danger', 'No se cargó el plan', '');
                        $("#app").niftyOverlay('hide');
                    });
                },
                agregarObjetivo: function () {
                    this.plan.objetivos.push({
                        descripcion: ''
                    })
                },
                agregarTipoAmbiente: function () {
                    this.plan.tipo_ambiente.push({
                        descripcion: '',
                        infraestructura: []
                    });
                },
                agregarRecursoDidactico: function () {
                    this.plan.recursosdidacticos.push({
                        cantidad: '',
                        descripcion: '',
                    });
                },
                agregarCertificacionProgresiva: function () {
                    this.plan.certificaciones.push({
                        requisitos: '',
                        denominacioncertificado: '',
                        periodoevaluacion: '',
                        unidadresponsable: ''
                    });
                },
                agregarInfraestructura: function (tipoambiente) {
                    tipoambiente.infraestructura.push({
                        cantidad: '',
                        capacidad: '',
                        mobiliario: [],
                        equipamiento: []
                    });
                },
                agregarMobiliario: function (infraestructura) {
                    infraestructura.mobiliario.push({
                        descripcion: ''
                    });
                },
                agregarEquipamiento: function (infraestructura) {
                    infraestructura.equipamiento.push({
                        descripcion: ''
                    });
                },
                agregarResolucion: function () {
                    this.plan.resoluciones.push({
                        descripcion: ''
                    });
                },
                agregarDocentesNombrados: function () {
                    this.plan.nombrados.push({
                        Trabajador: '',
                        pivot: {titulo: '', especialidad: ''}
                    });
                },
                agregarDocentesContratados: function () {
                    this.plan.contratados.push({
                        Trabajador: '',
                        pivot: {titulo: '', especialidad: ''}
                    });
                },

                agregarPersonalDirectivo: function () {
                    this.plan.personaldirectivo.push({
                        cargo: '',
                        nombre_completo: '',
                        ultimo_grado: '',
                        condicion_cargo: '',
                        fecha_inicio: '',
                        fecha_termino: ''
                    })
                },
                buscarGradoNombrado: function (Trabajador) {
                    var trabajador = _.find(this.plan.docentesnombrados, function (o) {
                        return o.Trabajador == Trabajador
                    });
                    return trabajador ? trabajador.grado.Descripcion : '-';
                },
                buscarGradoContratado: function (Trabajador) {
                    var trabajador = _.find(this.plan.docentescontratados, function (o) {
                        return o.Trabajador == Trabajador
                    });
                    return trabajador ? trabajador.grado.Descripcion : '-';
                },

                agregarLineaInvestigacion: function () {
                    this.plan.lineasinvestigacion.push({
                        linea: '',
                        definicion: '',
                        objetivos: ''
                    });
                }
                ,
                agregarPerfilDocente: function () {
                    this.plan.perfildocente.push({
                        descripcion: ''
                    });
                }
                ,
                agregarProblema: function (curso) {
                    curso.problemas.push({
                        descripcion: ''
                    });
                }
                ,
                agregarCapacidad: function (curso) {
                    curso.capacidades.push({
                        nombre: ''
                    });
                }
                ,
                agregarArea: function () {
                    this.plan.areasdesempenio.push({
                        descripcion: '',
                        competenciasespecificas: []
                    });
                }
                ,
                agregarEspecifica: function (areadesempenio) {
                    areadesempenio.competenciasespecificas.push({
                        descripcion: '',
                        unidadescompetenciasespecificas: []
                    });
                }
                ,
                agregarUnidadCompetenciaEspecifica: function (competenciaespecifica) {
                    competenciaespecifica.unidadescompetenciasespecificas.push({
                        descripcion: '',
                        codigo: ''
                    });
                }
                ,
                agregarFoda: function () {
                    this.plan.diagnosticocarrera.push({
                        titulo: '',
                        fortalezas: '',
                        debilidades: '',
                        oportunidades: '',
                        amenazas: '',
                        info_complementaria: ''
                    });
                }
                ,
                agregarCompetenciaAcademica: function () {
                    this.plan.competenciasacademicas.push({
                        descripcion: ''
                    });
                }
                ,
                agregarBaseLegal: function () {
                    this.plan.baseslegales.push({
                        nombre: ''
                    });
                }
                ,
                agregarCambio: function () {
                    this.plan.controlcambios.push({
                        version: '',
                        aprobo: '',
                        fechaaprobacion: '',
                        descripcion: '',
                        instrumento: ''
                    });
                }
                ,
                agregarMiembro: function () {
                    this.plan.comisionactualizacion.push({
                        cargo: '',
                        nombre: '',
                        vinculacion: ''
                    });
                }
                ,

                contarespecificas: function () {
                    let c = 0;

                    for (let u in this.plan.areasdesempenio) {
                        for (let competencia in this.plan.areasdesempenio[u].competenciasespecificas) {
                            c++;
                        }
                    }
                    return c;
                },

                obtenerNumero: function (numarea, numcompetencia) {
                    let c = 1;

                    for (area in this.plan.areasdesempenio) {
                        console.log(this.plan.areasdesempenio[area].competenciasespecificas);
                        for (especifica in this.plan.areasdesempenio[area].competenciasespecificas) {
                            if (area == numarea && numcompetencia == especifica) {
                                return c;
                            }
                            c++;
                        }
                    }
                    return c;
                }
            }
        })
        ;

        $('#demo-step-wz').bootstrapWizard({
            tabClass: 'wz-steps',
            nextSelector: '.next',
            previousSelector: '.previous',
            onTabClick: function (tab, navigation, index) {
                return false;
            },
            onInit: function () {
                $('#demo-step-wz').find('.finish').hide().prop('disabled', true);
            },
            onTabShow: function (tab, navigation, index) {
                var $total = navigation.find('li').length;
                var $current = index + 1;
                var $percent = (index / $total) * 100;
                var wdt = 100 / $total;
                var lft = wdt * index;
                var margin = (100 / $total) / 2;
                $('#demo-step-wz').find('.progress-bar').css({
                    width: $percent + '%',
                    'margin': 0 + 'px ' + margin + '%'
                });

                // If it's the last tab then hide the last button and show the finish instead
                if ($current >= $total) {
                    $('#demo-step-wz').find('.next').hide();
                    $('#demo-step-wz').find('.finish').show();
                    $('#demo-step-wz').find('.finish').prop('disabled', false);
                } else {
                    $('#demo-step-wz').find('.next').show();
                    $('#demo-step-wz').find('.finish').hide().prop('disabled', true);
                }
            }
        });
    </script>
@endsection
@section('css')
    <style>
        .vertical-orientation {
            transform: rotate(270deg);
            text-transform: uppercase;
        }
    </style>
@endsection