<div class="panel widget">
    <div class="widget-header bg-info text-center">
        <h4 class="mar-no pad-top">{{utf8_encode($trabajador->NombreCompleto)}}</h4>
        <p class="mar-btm">{{$trabajador->departamento->nombre}}</p>
    </div>
    <div class="widget-body">
        <img alt="Profile Picture" class="widget-img img-circle img-border-light" src="/images/av7.png">

        <div class="list-group bg-trans mar-no">
            <a class="list-group-item list-item-sm" href="#">
                <span class="label label-primary pull-right">{{$trabajador->condicion?utf8_encode($trabajador->condicion->Descripcion):'No definido'}}</span>
                Condicion
            </a>
            <a class="list-group-item list-item-sm" href="#">
                <span class="label label-success pull-right">{{$trabajador->dedicacion?utf8_encode($trabajador->dedicacion->Descripcion):'No definido'}}</span>
                Dedicacion
            </a>
            <a class="list-group-item list-item-sm" href="#">
                <span class="label label-danger pull-right">{{$trabajador->categoria?utf8_encode($trabajador->categoria->Descripcion):'No definido'}}</span>
                Categoría
            </a>
            <a class="list-group-item list-item-sm" href="#">
                <span class="label label-mint pull-right">{{$trabajador->cargo?utf8_encode($trabajador->cargo->Descripcion):'No definido'}}</span>
                Cargo
            </a>
        </div>
    </div>
</div>