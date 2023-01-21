@if (session('status'))
    <div class="col-12">
        <div class="alert alert-{{ session('alert') }} mt-3" role="alert">
            {{ session('status') }}
        </div>
    </div>
@endif
