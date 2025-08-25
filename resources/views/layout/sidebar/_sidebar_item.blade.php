<li id="{{ $id }}" class="{{ ends_with(request()->url(), $url) ? 'active-link' : '' }}">
    <a href="{{ $url }}" class="{{ isset($class) ? $class : '' }} {{isset($active) && $active ? 'standout' : ''}}" target="{{ isset($target) ? $target : '' }}">
        @if (isset($icon))
            <i class="{{ $icon }}"></i>
        @endif
        @if (isset($is_title) && $is_title)
            <span class="menu-title">
                <!--strong-->
        @endif
        @if (isset($strong) && $strong)
            <strong>{{ $text }}</strong>
        @else
            {{ $text }}
        @endif
        @if (isset($is_title) && $is_title)
            <!--/strong-->
            @if (isset($new) && $new)
                <span class="label label-success pull-right">N</span>
            @endif
            </span>
        @endif
    </a>
</li>
