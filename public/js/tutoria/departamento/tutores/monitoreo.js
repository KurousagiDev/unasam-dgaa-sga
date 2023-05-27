new Vue({
    el: "#app",
    data: {
        departamento_id: '',
        semestre: '',
        semestre_seleccionado: '',
        loading: false,
        departamentos: [],
        semestres: [],
        docentes: [],
        columnas: [
            {name: 'codigo', align: 'left', label: 'Código', field: 'codigo', sortable: true, exportable: true},
            {
                name: 'nombre_completo',
                align: 'left',
                label: 'Apellidos y Nombres',
                field: 'nombre_completo',
                sortable: true, exportable: true
            },
            {
                name: 'condicion',
                align: 'left',
                label: 'Condición',
                field: row => row.condicion.nombre,
                sortable: true, exportable: true
            },
            {name: 'tiene_carga', align: 'center', label: 'Tiene carga', field: 'tiene_carga', sortable: true, exportable: true},
            {name: 'es_tutor', align: 'center', label: 'Es tutor', field: 'es_tutor', sortable: true, exportable: true},
            {name: 'tutorados', align: 'right', label: 'Tutorados', field: 'tutorados', sortable: true, exportable: true},
            {name: 'seguimientos_tutorados', align: 'right', label: 'Tutorados con seguimientos', field: 'seguimientos_tutorados', sortable: true, exportable: true},
            {name: 'seguimientos_tutorados_sin', align: 'right', label: 'Tutorados sin seguimientos', field: 'seguimientos_tutorados', sortable: true, exportable: true},
            {name: 'seguimientos', align: 'right', label: 'Seguimientos totales', field: 'seguimientos', sortable: true, exportable: true},
            {name: 'informes_tutorados', _align: 'right', label: 'Tutorados con informes', field: 'informes_tutorados', sortable: true, exportable: true},
            {name: 'informes_tutorados_sin', _align: 'right', label: 'Tutorados sin informes', field: 'informes_tutorados', sortable: true, exportable: true},
            {name: 'informes', align: 'right', label: 'Informes totales', field: 'seguimientos_tutorados', sortable: true, exportable: true},
            {name: 'designar', align: 'center', label: 'Designar', field: 'designar', sortable: true, exportable: false}
        ],
        filtro: '',
        pagination: {rowsPerPage: 20},
        exportar: false,
        ver_tabla_exportar: false
    },
    created: function () {
        this.departamento_id = $("#departamento_id").val();
        this.semestre = $("#semestre").val();
        this.semestre_seleccionado = $("#semestre").val();
    },
    mounted: function () {
        this.obtenerDocentes();
    },
    methods: {
        obtenerDocentes: function () {
            this.loading = true;
            this.$http.get($("#ruta_index").val(), {
                params: {
                    semestre: this.semestre
                }
            }).then(function (response) {
                this.docentes = response.data.docentes;
                this.departamentos = response.data.departamentos;
                this.departamento_id = response.data.departamento;
                this.semestres = response.data.semestres;
                this.semestre = response.data.semestre;
                this.semestre_seleccionado = response.data.semestre;
                this.loading = false;
            }).catch(function (response) {
                this.loading = false;
            });
        },
        designarDocente: function (docente) {
            docente.loading = true;
            this.$http.post($("#ruta_index").val(), {
                docente: docente.id,
                semestre: this.semestre_seleccionado
            }).then(function (response) {
                docente.loading = false;
                docente.es_tutor = response.data.es_tutor;
                docente.tutor_id = response.data.tutor_id;
            }).catch(function (response) {
                docente.loading = false;
            });
        },
        quitarDesignacion: function (docente) {
            docente.loading = true;
            this.$http.delete($("#ruta_index").val() + '/' + docente.tutor_id).then(function (response) {
                docente.loading = false;
                docente.es_tutor = response.data.es_tutor;
                docente.tutor_id = response.data.tutor_id;
            }).catch(function (response) {
                docente.loading = false;
            });
        }
    },
    computed: {
        visibleColumns: function(){
            let columns = ['codigo','nombre_completo','condicion','tiene_carga','es_tutor','tutorados',
            'seguimientos_tutorados',
            'seguimientos_tutorados_sin',
            'seguimientos',
            'informes_tutorados',
            'informes_tutorados_sin',
            'informes',
        ];
            if(!this.$q.screen.gt.xs){
                columns = ['nombre_completo','designar'];
            }
            return columns;
        }
    }
});