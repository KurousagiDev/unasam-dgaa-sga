@extends('layouts.nifty3.app')
@section('pagetitle', 'Malla curricular - ' . $escuela->nombre)

{{-- Titulo --}}
@section('title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#">Escuela</a></li>
            <li class="breadcrumb-item"><a href="#">{{ $escuela->nombre }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Malla curricular</li>
        </ol>
    </nav>
    <h1 class="page-title mb-0 mt-2">Malla curricular</h1>
    <p class="lead">
        Plan de estudios — Currícula {{ $curricula }} — {{ $escuela->nombre }}
    </p>
@endsection

{{-- Contenido --}}
@section('content')
    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Diagrama de malla curricular</h5>
                    <p class="text-muted mb-3">
                        Visualice los cursos y sus prerrequisitos. Puede panear, seleccionar y mover nodos con el mouse.
                    </p>
                    <div id="sample" class="overflow-auto">
                        <div id="myDiagramDiv"
                             style="border: solid 1px #dee2e6; width:100%; min-width:1000px; height:1000px; border-radius: .375rem;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Custom Imports --}}
@section('css')
@endsection
@section('js')
    <script src="https://unpkg.com/gojs@2.0.3/release/go.js"></script>
    <script>
        var MINLENGTH = 200;  // this controls the minimum length of any swimlane
        var MINBREADTH = 100;  // this controls the minimum breadth of any non-collapsed swimlane


        function computeMinPoolSize() {
            var len = MINLENGTH;
            myDiagram.findTopLevelGroups().each(function (lane) {
                var holder = lane.placeholder;
                if (holder !== null) {
                    var sz = holder.actualBounds;
                    len = Math.max(len, sz.height);
                }
                var box = lane.selectionObject;
                // naturalBounds instead of actualBounds to disregard the shape's stroke width
                len = Math.max(len, box.naturalBounds.height);
            });
            return new go.Size(NaN, len);
        }

        // compute the minimum size for a particular Lane Group
        function computeLaneSize(lane) {
            // assert(lane instanceof go.Group);
            var sz = computeMinLaneSize(lane);
            if (lane.isSubGraphExpanded) {
                var holder = lane.placeholder;
                if (holder !== null) {
                    var hsz = holder.actualBounds;
                    sz.width = Math.max(sz.width, hsz.width);
                }
            }
            // minimum breadth needs to be big enough to hold the header
            var hdr = lane.findObject("HEADER");
            if (hdr !== null) sz.width = Math.max(sz.width, hdr.actualBounds.width);
            return sz;
        }

        // determine the minimum size of a Lane Group, even if collapsed
        function computeMinLaneSize(lane) {
            if (!lane.isSubGraphExpanded) return new go.Size(1, MINLENGTH);
            return new go.Size(MINBREADTH, MINLENGTH);
        }


        function PoolLayout() {
            go.GridLayout.call(this);
            this.cellSize = new go.Size(1, 1);
            this.wrappingColumn = Infinity;
            this.wrappingWidth = Infinity;
            this.spacing = new go.Size(50, 50);
            this.alignment = go.GridLayout.Position;
        }
        go.Diagram.inherit(PoolLayout, go.GridLayout);

        PoolLayout.prototype.doLayout = function (coll) {
            var diagram = this.diagram;
            if (diagram === null) return;
            diagram.startTransaction("PoolLayout");
            // make sure all of the Group Shapes are big enough
            var minsize = computeMinPoolSize();
            diagram.findTopLevelGroups().each(function (lane) {
                if (!(lane instanceof go.Group)) return;
                var shape = lane.selectionObject;
                if (shape !== null) {  // change the desiredSize to be big enough in both directions
                    var sz = computeLaneSize(lane);
                    shape.width = (!isNaN(shape.width)) ? Math.max(shape.width, sz.width) : sz.width;
                    shape.height = (isNaN(shape.height) ? minsize.height : Math.max(shape.height, minsize.height));
                    var cell = lane.resizeCellSize;
                    if (!isNaN(shape.width) && !isNaN(cell.width) && cell.width > 0) shape.width = Math.ceil(shape.width / cell.width) * cell.width;
                    if (!isNaN(shape.height) && !isNaN(cell.height) && cell.height > 0) shape.height = Math.ceil(shape.height / cell.height) * cell.height;
                }
            });
            // now do all of the usual stuff, according to whatever properties have been set on this GridLayout
            go.GridLayout.prototype.doLayout.call(this, coll);
            diagram.commitTransaction("PoolLayout");
        };

        function init() {
            if (window.goSamples) goSamples();  // init for these samples -- you don't need to call this

            var $ = go.GraphObject.make;  // for conciseness in defining templates

            myDiagram = $(go.Diagram, "myDiagramDiv",  // create a Diagram for the DIV HTML element
                {
                    "undoManager.isEnabled": true,  // enable undo & redo
                    layout: $(go.LayeredDigraphLayout ),
                //   contentAlignment: go.Spot.TopCenter
                });

            // define a simple Node template

            myDiagram.nodeTemplate =
                $(go.Node, "Horizontal",
                    new go.Binding("location", "loc", go.Point.parse).makeTwoWay(go.Point.stringify),
                    $(go.Shape, "Rectangle", {
                            fill: '#009CCC', strokeWidth: 1, stroke: '#009CCC',
                            width: 6, stretch: go.GraphObject.Vertical, alignment: go.Spot.Left,
                            // if a user clicks the colored portion of a node, cycle through colors
                            click: function (e, obj) {
                                myDiagram.startTransaction("Update node color");
                                var newColor = parseInt(obj.part.data.color) + 1;
                                if (newColor > noteColors.length - 1) newColor = 0;
                                myDiagram.model.setDataProperty(obj.part.data, "color", newColor);
                                myDiagram.commitTransaction("Update node color");
                            }
                        }
                    ),
                    $(go.Panel, "Auto",
                        $(go.Shape, "Rectangle", {fill: "white", stroke: '#CCCCCC'}),
                        $(go.Panel, "Table",
                            {width: 130, minSize: new go.Size(NaN, 50)},
                            $(go.TextBlock,
                                {
                                    name: 'TEXT',
                                    margin: 6, font: '11px Lato, sans-serif', editable: true,
                                    stroke: "#000", maxSize: new go.Size(130, NaN),
                                    alignment: go.Spot.TopLeft
                                },
                                new go.Binding("text", "text").makeTwoWay())
                        )
                    )
                );

            myDiagram.linkTemplate =
                $(go.Link,
                    {
                        routing: go.Link.Orthogonal,
                        // may be either Orthogonal or AvoidsNodes
                        corner: 10,
                        curve: go.Link.JumpOver,

                        fromSpot: go.Spot.RightSide, toSpot: go.Spot.LeftSide
                    },
                    $(go.Shape),
                    $(go.Shape, {toArrow: "Standard"})
                );

            myDiagram.groupTemplate =
                $(go.Group, "Vertical",
                    {
                        selectable: true,
                        selectionObjectName: "SHAPE", // even though its not selectable, this is used in the layout
                        layerName: "Background",  // all lanes are always behind all nodes and links
                        layout: $(go.TreeLayout),
                    },
                    new go.Binding("location", "loc", go.Point.parse).makeTwoWay(go.Point.stringify),
                    new go.Binding("isSubGraphExpanded", "expanded").makeTwoWay(),
                    // the lane header consisting of a TextBlock and an expander button
                    $(go.Panel, "Horizontal",
                        {
                            name: "HEADER",
                            angle: 0,  // maybe rotate the header to read sideways going up
                           // alignment: go.Spot.Left
                        },
                        $("SubGraphExpanderButton", {margin: 5}),  // this remains always visible
                        $(go.Panel, "Horizontal",  // this is hidden when the swimlane is collapsed
                            new go.Binding("visible", "isSubGraphExpanded").ofObject(),
                            $(go.TextBlock,  // the lane label
                                {font: "15px Lato, sans-serif", editable: true, margin: new go.Margin(2, 0, 0, 0)},
                                new go.Binding("text", "text").makeTwoWay())
                        )
                    ),  // end Horizontal Panel
                    $(go.Panel, "Auto",  // the lane consisting of a background Shape and a Placeholder representing the subgraph
                        $(go.Shape, "Rectangle",  // this is the resized object
                            {name: "SHAPE", fill: "#F1F1F1", stroke: null, strokeWidth: 4},
                            new go.Binding("fill", "isHighlighted", function (h) {
                                return h ? "#D6D6D6" : "#F1F1F1";
                            }).ofObject(),
                            new go.Binding("desiredSize", "size", go.Size.parse).makeTwoWay(go.Size.stringify)),
                        $(go.Placeholder,
                            {padding: 12, alignment: go.Spot.TopLeft}),
                        $(go.TextBlock,  // this TextBlock is only seen when the swimlane is collapsed
                            {
                                name: "LABEL",
                                font: "15px Lato, sans-serif", editable: true,
                                angle: 90, alignment: go.Spot.TopLeft, margin: new go.Margin(4, 0, 0, 2)
                            },
                            new go.Binding("visible", "isSubGraphExpanded", function (e) {
                                return !e;
                            }).ofObject(),
                            new go.Binding("text", "text").makeTwoWay())
                    )  // end Auto Panel
                );  // end Group


            // but use the default Link template, by not setting Diagram.linkTemplate

            // create the model data that will be represented by Nodes and Links
            var items = [];
            cursos = {!!$cursos!!};
            for (var i in cursos) {
                var a = cursos[i].text;
                cursos[i].text = a.replace("<br>", "\n");
                var a = cursos[i].text;
                cursos[i].text = a.replace("<br>", "\n");
                items.push(cursos[i]);
            }

            myDiagram.model = new go.GraphLinksModel(items,{!!$prerequisitos!!});
        }

        $(document).ready(function () {
            init();
        });
    </script>
@endsection
