@include('layouts.nifty3.common.status_message')
@if (count($errors) > 0)
    <div class="col-12 col-md-8 offset-md-2 mt-3">
        <div class="alert alert-danger pb-0">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
