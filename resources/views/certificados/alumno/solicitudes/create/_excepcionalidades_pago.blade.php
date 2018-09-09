<div class="row">
    <input type="hidden" value="{{$excepcionalidades}}" id="excepcionalidades">

    <div class="col-md-8">
        <div class="form-block">
            <p>De tener alguna <strong>Excepcionalidad del Pago </strong>, elegir el motivo</p>
            <input v-for="(index, excepcion) in excepcionalidades"
                   type="radio" name="excepcionalidadPago"
                   class="labelauty-async"
                   :id="'excepcion-'+excepcion.id"
                   v-model="excepcionalidad"
                   :data-labelauty="excepcion.descripcion"
                   :value="excepcion">
        </div>
        <input type="hidden" name="excepcionalidad_id" :value="excepcionalidad.id">

    </div>
    <div class="col-md-4">
        <div class="row">
            <h5>Descuento: @{{ certificado.descuento }}%</h5>
        </div>
    </div>
</div>
{{--}}
<div class="row">
    <div class="col-md-12">

        <div id="demo-preview-alert-1" class="demo-preview-alert"
             style="display: block;">

            <!-- Alert layout example -->
            <div class="alert alert-success media fade in">
                <h4 class="alert-title">Continue</h4>
                Averigue si forma parte de los beneficios de pago
            </div>
            <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

        </div>
        <div id="demo-preview-alert-2" class="demo-preview-alert"
             style="display: none;">

            <!-- Alert layout example -->
            <div class="alert alert-info media fade in">
                <h4 class="alert-title">Descuento por ser Trabajador en la
                    universidad o
                    progenitor en Planilla</h4>

                <p class="alert-message">Adjuntar constancia de trabajo del
                    progenitor o su
                    constancia de trabajador de serlo usted
                    <!--<a href="#" class="alert-link text-bold">inbox</a> -->
                </p>
            </div>
            <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

        </div>
        <div id="demo-preview-alert-3" class="demo-preview-alert"
             style="display: none;">

            <!-- Alert layout example -->
            <div class="alert alert-warning media fade in">
                <div class="media-left">
													<span class="icon-wrap icon-wrap-xs icon-circle alert-icon">
														<i class="fa fa-bolt fa-lg"></i>
													</span>
                </div>
                <div class="media-body">
                    <h4 class="alert-title">Adjuntar Resolución</h4>

                    <p class="alert-message">Deberá adjuntarla y especificar
                        la
                        razón</p>
                </div>
            </div>
            <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

        </div>
        <div id="demo-preview-alert-4" class="demo-preview-alert"
             style="display: none;">

            <!-- Alert layout example -->
            <div class="alert alert-primary media fade in">
                <h4 class="alert-title">Excepción por Ayudantía de
                    Cátedra</h4>

                <p class="alert-message">Adjuntar constancia de ayudantía
                    expedida
                    por su
                    Dirección de Escuela

                </p>
            </div>
            <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

        </div>

    </div>
</div>
<div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6">
        <a class="btn btn-purple btn-rounded btn-labeled fa fa-gift"
           name="pago" onclick="calcular()">Calcule el
            Monto de Pago
        </a>
    </div>
    <div class="col-md-3">
        <input type="text" id="monto" readonly class="form-control"
               placeholder="S/. nuevos soles">
    </div>
</div>
<div class="row">
    <hr>
    <br>
</div>
--}}