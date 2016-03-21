<div id="floating-bottom-right" class="floating-container">
    <div class="alert-wrap animated">
        <div class="alert alert-{{$type}}" role="alert">
            <button class="close" type="button" data-dismiss="alert"><i class="fa fa-times-circle"></i></button>
            <div class="media">
                <strong>{{$type=='success'?'¡Hecho!':'¡Error!'}}</strong> {{$message}}
            </div>
        </div>
    </div>
</div>