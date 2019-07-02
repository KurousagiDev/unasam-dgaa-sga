@extends('layout.principal')
@section('content')
    <div class="panel">
        <div class="panel-body">
            <div id="mynetwork"></div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.js"></script>
    <script>
        var options = {
            "nodes": {
                "shape": "box",
            },
            "edges": {
                "smooth": {
                    "forceDirection": "none"
                }
            },
            "physics": {
                "minVelocity": 0.75
            }
        }

        var nodes = new vis.DataSet({!! $cursos !!});

        // create an array with edges
        var edges = new vis.DataSet({!! $prerequisitos !!});
        var container = document.getElementById('mynetwork');

        // provide the data in the vis format
        var data = {
            nodes: nodes,
            edges: edges
        };
        // initialize your network!
        var network = new vis.Network(container, data, options);
    </script>
@endsection
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/vis/4.21.0/vis.min.css">
    <style>
        #mynetwork {
            width: 1200px;
            height: 1200px;
            border: 1px solid lightgray;
        }
    </style>
@endsection