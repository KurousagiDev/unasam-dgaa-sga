@extends('layout.principal')
@section('content')
    <div class="fluid" id="app" data-target="#app">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-body">
                    <iframe title="BI_escuela_rendimiento_academico" width="100%" height="541.25"
                            src="https://app.powerbi.com/reportEmbed?reportId=6de7e073-f7d6-4a93-9053-519d2a043d60&autoAuth=true&ctid=c5d23b09-af01-4aec-ab74-7a5d1da01084&config=eyJjbHVzdGVyVXJsIjoiaHR0cHM6Ly93YWJpLXBhYXMtMS1zY3VzLXJlZGlyZWN0LmFuYWx5c2lzLndpbmRvd3MubmV0LyJ9"
                            frameborder="0" allowFullScreen="true">
                    </iframe>
                </div>
                <div class="panel-body">

                    <iframe title="BI_escuela_matriculas" width="100%" height="541.25"
                            src="https://app.powerbi.com/reportEmbed?reportId=1770d60e-ebed-452c-9fb8-25caf140a424&autoAuth=true&ctid=c5d23b09-af01-4aec-ab74-7a5d1da01084&config=eyJjbHVzdGVyVXJsIjoiaHR0cHM6Ly93YWJpLXBhYXMtMS1zY3VzLXJlZGlyZWN0LmFuYWx5c2lzLndpbmRvd3MubmV0LyJ9"
                            frameborder="0" allowFullScreen="true"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection
