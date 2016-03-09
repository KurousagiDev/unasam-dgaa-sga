@if (count($errors) > 0)
    <div id="floating-bottom-right" class="floating-container">
        <div class="alert-wrap in animated jellyIn">
            <div class="alert alert-danger" role="alert">
                <button class="close" type="button" data-dismiss="alert"><i class="fa fa-times-circle"></i></button>
                <div class="media">
                    <ul class="list-group">
                        <li class="list-group-item-danger"><strong>¡Error!</strong></li>
                        @foreach ($errors->all() as $error)
                            <li class="list-group-item-danger">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
