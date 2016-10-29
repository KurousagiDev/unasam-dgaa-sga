Vue.http.headers.common['X-CSRF-TOKEN'] = $('#token').attr('value');
Vue.config.devtools = true;

Vue.mixin({
    methods: {
        notify: function ($type, $title, $text) {
            $.niftyNoty({
                type: $type,
                container: "floating",
                title: $title,
                message: $text,
                closeBtn: true,
                timer: 3000
            });
        }
    },
    components: {
        datatable: {
            props: ['tableData', 'api', 'headers'],
            template: '<table style="width: 100%;"  class="table table-hover table-condensed"></table>',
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
                $("#table_div").niftyOverlay(({
                    title: 'Cargando...',
                    desc: 'Recuperando datos'
                }));
                var self = this;
                this.$http.get(this.api).then(function (response) {
                    self.rows = response.data;
                    this.$dispatch('tableData', response.data);
                    $("#table_div").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data.message, 'error');
                });
            },
            ready: function () {
                $("#table_div").niftyOverlay('show');
                this.dtHandle = $(this.$el).DataTable({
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
                            extend: 'print',
                            text: 'Imprimir',
                            className: 'btn btn-default btn-hover-mint btn-labeled fa fa-print',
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
                            extend: 'pdfHtml5',
                            className: 'btn btn-default btn-hover-danger btn-labeled fa fa-file-pdf-o',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            className: 'btn btn-default btn-hover-success btn-labeled fa fa-file-excel-o'
                        },
                        {
                            extend: 'colvis',
                            text: 'Columnas',
                            className: 'btn btn-default btn-hover-info btn-labeled fa fa-eye'
                        }
                    ]
                });
                this.dtHandle.buttons()
                    .container()
                    .appendTo('#table_buttons_container');
            }
        }
    }
});

Vue.directive('ajax', {
    params: ['complete'],

    bind: function () {
        this.el.addEventListener(
            'submit', this.onSubmit.bind(this)
        );
    },

    onSubmit: function (e) {
        e.preventDefault();
        var correct = this.vm.submit();

        if (correct) {
            var requestType = this.getRequestType();
            this.vm
                .$http[requestType](this.el.action, this.vm.$data)
                .then(this.onComplete.bind(this))
                .catch(this.onError.bind(this));
        }
    },

    onComplete: function () {
        if (this.params.complete) {
            $.niftyNoty({
                type: "success",
                container: "floating",
                title: 'Correcto',
                message: this.params.complete,
                closeBtn: true,
                timer: 4000
            });
        }
        this.vm.reset();
    },

    onError: function (response) {

        for (var firsterror in response.data) break;

        $.niftyNoty({
            type: "danger",
            container: "floating",
            title: "Error!",
            message: response.data[firsterror],
            closeBtn: true,
            timer: 4000
        });
        this.vm.error();
    },

    getRequestType: function () {
        var method = this.el.querySelector('input[name="_method"]');
        return (method ? method.value : this.el.method).toLowerCase();
    }
});
