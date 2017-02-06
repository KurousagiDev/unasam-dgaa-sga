<template>
    <table style="width: 100%;" class="table table-hover table-condensed"></table>
</template>
<script>
    export default {
            props: ['tableData', 'api', 'headers', 'primary_key'],
            data: function () {
                return {
                    rows: [],
                    headers: this.headers,
                    dtHandle: null
                }
            },
            watch: {
                tableData: function (val) {
                    let vm = this;
                    vm.rows = [];
                    val.forEach(function (item) {
                        let row = [];
                        for (var property in item) {
                            if (item.hasOwnProperty(property)) {
                                row[property] = item[property]
                            }
                        }
                        vm.rows.push(row);
                    });
                    vm.dtHandle.clear();
                    vm.dtHandle.rows.add(vm.rows);
                    vm.dtHandle.draw();
                }
            },
            created: function () {
               this.fetchData(false);
            },
            methods: {
                fetchData(refreshed){
                    $("#table_div").niftyOverlay(({
                        title: 'Cargando...',
                        desc: 'Recuperando datos'
                    }));
                    if(refreshed){
                        $("#table_div").niftyOverlay('show');
                    }
                    var self = this;
                    this.$http.get(this.api).then(function (response) {
                        self.rows = response.data;
                        this.$dispatch('tableData', response.data);
                        $("#table_div").niftyOverlay('hide');
                    }).catch(function (response) {
                        swal('Error', response.data.message, 'error');
                    });
                }
            },
            events: {
            	refreshData: function() {
                	this.fetchData(true);
                }
            },
            ready: function () {
                var self = this;
                $("#table_div").niftyOverlay('show');
                this.dtHandle = $(this.$el).DataTable({
                    select: {
                        style:    'os',
                        selector: 'td:first-child'
                    },
                    rowId: this.primary_key,
                    columns: this.headers,
                    data: this.rows,
                    pageLength: 25,
                    language: {
                        "sProcessing": "Procesando...",
                        "sLengthMenu": "Mostrar _MENU_ registros",
                        "sZeroRecords": "No se encontraron resultados",
                        "sEmptyTable": "Ningún dato disponible en esta tabla",
                        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                        "sInfoPostFix": "",
                        "sSearch": "Buscar:",
                        "sUrl": "",
                        "sInfoThousands": ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst": "Primero",
                            "sLast": "Último",
                            "sNext": "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        }
                    },
                    buttons: [
                        {
                            extend: 'pdfHtml5',
                            className: 'btn btn-danger btn-labeled fa fa-file-pdf-o',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            className: 'btn btn-success btn-labeled fa fa-file-excel-o'
                        },
                        {
                            extend: 'print',
                            text: 'Imprimir',
                            className: 'btn btn-primary btn-labeled fa fa-print',
                            customize: function (win) {
                                $(win.document.body)
                                    .css('font-size', '8pt !important')
                                    .prepend(
                                        '<img src="/images/logo_fras_lg.png" />'
                                    );

                                $(win.document.body).find('table')
                                    .addClass('compact')
                                    .addClass('table-condensed')
                                    .css('font-size', '7pt');
                                $(win.document.body).find('tr')
                                    .addClass('pad-no')
                            },
                            exportOptions: {
                                columns: ':visible',
                            }
                        },
                        {
                            extend: 'colvis',
                            text: 'Ver/Ocultar columnas',
                            className: 'btn btn-purple btn-labeled fa fa-eye'
                        }
                    ]
                });
                this.dtHandle.buttons()
                    .container()
                    .appendTo('#table_buttons_container');
                this.$dispatch('table', this.dtHandle);
            }
        }



</script>