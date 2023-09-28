<div class="modal fade" id="editCargosModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">6. Cargos directivos</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Cargo" class="control-label">Nombre del cargo: </label>
                           <input type="text" class="form-control" id="Cargo" name="Cargo"
                                  v-model="actividad.cargo"
                                  placeholder="Cargo" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.cargo, actividad.cargos)"></button>
                   </div>
               </div>
               <hr>
               Lista de cargos:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" v-for="cargo in actividad.cargos" track-by="$index">
                           <span @click.prevent="removeItem(actividad.cargo, actividad.cargos)"
                                 class="badge badge-danger">X</span>
                           @{{ cargo }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div>
<div class="modal fade" id="editAutoridadesModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">7. Autoridades</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Cargo" class="control-label">Nombre del cargo de autoridad: </label>
                           <input type="text" class="form-control" id="Autoridad" name="Autoridad"
                                  v-model="actividad.autoridad"
                                  placeholder="Autoridad" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.autoridad, actividad.autoridades)"></button>
                   </div>
               </div>
               <hr>
               Lista de cargos:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" track-by="$index"
                           v-for="autoridad in actividad.autoridades">
                           <span @click.prevent="removeItem(autoridad, actividad.autoridades)"
                                 class="badge badge-danger">X</span>
                           @{{ autoridad }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div>
<div class="modal fade" id="editComiPermaModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">7. Comisiones permantes</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Cargo" class="control-label">Nombre de la comisión: </label>
                           <input type="text" class="form-control" id="Comision" name="Comision"
                                  v-model="actividad.comision_permanente"
                                  placeholder="Comision" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.comision_permanente, actividad.comisiones_permanentes)"></button>
                   </div>
               </div>
               <hr>
               Lista de comisiones permanentes:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" track-by="$index"
                           v-for="comision in actividad.comisiones_permanentes">
                           <span @click.prevent="removeItem(comision, actividad.comisiones_permanentes)"
                                 class="badge badge-danger">X</span>
                           @{{ comision }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div>
<div class="modal fade" id="editComiTransiModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">8. Comisiones transitorias</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Cargo" class="control-label">Nombre de la comisión: </label>
                           <input type="text" class="form-control" id="Comision1" name="Comision1"
                                  v-model="actividad.comision_transitoria"
                                  placeholder="Comision" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.comision_transitoria, actividad.comisiones_transitorias)"></button>
                   </div>
               </div>
               <hr>
               Lista de comisiones transitorias:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" track-by="$index"
                           v-for="comision in actividad.comisiones_transitorias">
                           <span @click.prevent="removeItem(comision, actividad.comisiones_transitorias)"
                                 class="badge badge-danger">X</span>
                           @{{ comision }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div>
<div class="modal fade" id="editProduccionModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">9. Producción Intelectual</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Cargo" class="control-label">Nombre de la producción
                               intelectual: </label>
                           <input type="text" class="form-control" id="Produccion" name="Produccion"
                                  v-model="actividad.produccion"
                                  placeholder="Produccion" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.produccion, actividad.producciones)"></button>
                   </div>
               </div>
               <hr>
               Lista de producciones:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" track-by="$index"
                           v-for="produccion in actividad.producciones">
                           <span @click.prevent="removeItem(produccion, actividad.producciones)"
                                 class="badge badge-danger">X</span>
                           @{{ produccion }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div> 
<div class="modal fade" id="editGrupoModal" tabindex="-1" role="dialog">
   <div class="modal-dialog" role="document">
       <div class="modal-content">
           <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                         aria-hidden="true">&times;</span></button>
               <h4 class="modal-title">14. Actividades con grupos de interés</h4>
           </div>
           <div class="modal-body">
               <div class="row">
                   <div class="col-md-8">
                       <div class="form-group">
                           <label for="Actividad" class="control-label">Nombre de la actividad: </label>
                           <input type="text" class="form-control" id="Actividad" name="Actividad"
                                  v-model="actividad.grupo_interes"
                                  placeholder="Actividad" required>
                       </div>
                   </div>
                   <div class="col-md-4">
                       <label>&nbsp;</label><br>
                       <button class="btn btn-icon fa fa-plus btn-primary"
                               @click.prevent="addItem(actividad.grupo_interes, actividad.grupos_interes)"></button>
                   </div>
               </div>
               <hr>
               Lista de actividades:
               <div class="row">
                   <ul class="list-group">
                       <li class="list-group-item" track-by="$index"
                           v-for="grupo_interes in actividad.grupos_interes">
                           <span @click.prevent="removeItem(grupo_interes, actividad.grupos_interes)"
                                 class="badge badge-danger">X</span>
                           @{{ grupo_interes }}
                       </li>
                   </ul>
               </div>
           </div>
           <div class="modal-footer">
               <button type="button" class="btn btn-default btn-hover-primary" data-dismiss="modal">Cerrar
               </button>
           </div>
       </div>
   </div>
</div>