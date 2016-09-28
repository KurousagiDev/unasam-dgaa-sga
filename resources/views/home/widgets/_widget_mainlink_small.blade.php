<div class="col-md-{{$size}} col-lg-{{$size}}">
    <div class="panel media middle">
        <a href="{{$a}}">
            <div class="media-left bg-{{$bg}} pad-all">
                <span class="icon-wrap icon-wrap-sm icon-bar">
					<i class="fa {{$icon}} fa-2x"></i>
				</span>
            </div>
            <div class="media-body pad-lft">
                <p class="text-2x mar-no text-thin">{{$text}}</p>

                <p class="text-muted mar-no">{{isset($desc)?$desc:''}}</p>
            </div>
        </a>
    </div>
</div>