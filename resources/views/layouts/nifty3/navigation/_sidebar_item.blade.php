<li class="nav-item">
    <a id="{{ $id }}" href="{{ $url }}" class="nav-link mininav-toggle 
    {{ ends_with(request()->url(), $url) ? 'active' : '' }}
    {{ isset($active) && $active ? 'standout' : '' }}
    {{ isset($class) ? $class : '' }}" target="{{ isset($target) ? $target : '' }}">
        @if (isset($icon))
            <i class="{{ $icon }} fs-5 me-2"></i>
        @endif
        <span class="nav-label mininav-content ms-1">
            @if (isset($strong) && $strong)
                <strong>{{ $text }}</strong>
            @else
                {{ $text }}
            @endif
            <!--/strong-->
            @if (isset($new) && $new)
                <span class="badge bg-info ms-auto">N</span>
            @endif
        </span>
    </a>
</li>
