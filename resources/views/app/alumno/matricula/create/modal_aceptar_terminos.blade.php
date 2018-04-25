<div class="modal fade" id="modal_aceptar_terminos" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" id="modal_1"
         data-target="#modal_1">
        <div class="modal-content">
            <div class="modal-header">
                @if(user()->administrador())
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                @endif
                <h4 class="modal-title">
                    {{ utf8_encode($compromiso->nombre)}}
                </h4>
            </div>
            <div class="modal-body">
                {!! utf8_encode($compromiso->descripcion) !!}
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <form action="{{route('alumno.compromiso.store', $alumno)}}" method="POST">
                            {{csrf_field()}}
                            <input type="hidden" name="compromiso_id" value="{{$compromiso->id}}">
                            <input type="hidden" name="aceptado" value="1">
                            <button type="submit" class="btn btn-bordered-primary btn-rounded btn-hover-primary">
                                Acepto haber leído estos términos
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
