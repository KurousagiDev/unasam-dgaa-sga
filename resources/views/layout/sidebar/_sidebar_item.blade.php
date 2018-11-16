<li id="{{$id}}">
    <a href="{{$url}}" class="{{isset($class)?$class:''}}" target="{{isset($target)?$target:''}}">
        @if(isset($icon))
            <i class="{{$icon}}"></i>
        @endif
        @if($is_title)
            <span class="menu-title">
            <!--strong-->
                @endif
                {{$text}}
                @if($is_title)
                        <!--/strong-->
            </span>
        @endif
    </a>
</li>
