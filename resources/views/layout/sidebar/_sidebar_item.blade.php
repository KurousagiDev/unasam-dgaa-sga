<li id="{{$id}}">
    <a href="{{$url}}">
        <i class="fa {{$icon}}"></i>
        @if($is_title)
            <span class="menu-title">
            <strong>
                @endif
                {{$text}}
                @if($is_title)
            </strong>
            </span>
        @endif
    </a>
</li>
