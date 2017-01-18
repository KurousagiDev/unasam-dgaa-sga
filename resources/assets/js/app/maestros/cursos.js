import datatable from '../../components/util/datatable.vue';
import modal from '../../components/util/modal.vue';

new Vue({
    el: '#app',
    data: {
        escuelas: [],
        escuela: 0,
        curricula: 0,
        cursos: [],
        table: {},
        editItemKey: '',
        headers: [
            {"data": null, "defaultContent": "", "orderable": false, "className": "select-checkbox", "width": "3%"},
            {"data": "ciclo.Valor", "title": "Valor", "width": "9%",  visible: false},
            {"data": "Curso", "title": "Código", "width": "9%"},
            {"data": "Nombre", "title": "Curso", "className": "nowrap"},
            {"data": "Ciclo", "title": "Ciclo", "width": "4%"},
            {"data": "TipoCurso", "title": "Tipo", "width": "4%"},
            {"data": "NumeroCreditos", "title": "Créd.", "width": "4%", visible: false},
            {"data": "HorasTeoria", "title": "H.T.", "width": "4%", visible: false},
            {"data": "HorasPractica", "title": "H.P.", "width": "4%", visible: false},
            {"data": "requiere_laboratorio", "title": "Requiere laboratorio"},
            {"data": "requiere_equipo_especializado", "title": "Requiere equipo especializado"},
            {"data": "cantidad_equipo_especializado", "title": "Cantidad de equipos especializados"},
            {"data": "estudiantes_equipo_especializado", "title": "Cuantos estudiantes asigna por equipo"},
            {"data": "nombre_equipo_especializado", "title": "Nombre del equipo especializado"},
            {"data": "requiere_turno_especial", "title": "Requiere de turno especial"},
            {"data": "motivo_turno_especial", "title": "Indique cual"}

        ],
        createModal: false,
        editModal: false,
        showModal: false,
        item: {
            Curso: '', Nombre: '',
            requiere_laboratorio: '', requiere_equipo_especializado: '',
            cantidad_equipo_especializado: '', estudiantes_equipo_especializado: '', nombre_equipo_especializado: '',
            requiere_turno_especial: '', motivo_turno_especial: ''
        }
    },
    components: {datatable, modal},
    ready: function () {
        var escuelas = $("#escuelas");
        this.escuelas = JSON.parse(escuelas.val());
        escuelas.remove();
    },
    methods: {

        seleccionarCurricula: function (curricula) {
            _.map(this.escuela.curriculas, function (curricula) {
                return curricula.seleccionado = false;
            });
            curricula.seleccionado = true;
            this.curricula = curricula;
        },
        fetchCursos: function () {
            var self = this;
            this.$http.get('/api/cursos', {
                curricula: self.curricula.Curricula,
                escuela: self.escuela.escuela_id
            }).then(function (response) {
                this.cursos = response.data.cursos
            }).catch(function () {

            });
        },
        create () {
            this.createModal = true;
        },
        store (){
            this.$http.post('', {
                item: this.item
            }).then(function (response) {
                this.semestres.push(this.item);
                this.item = {};
                this.createModal = false;
                swal("Agregado", response.data.message ? response.data.message : "Elemento agregado correctamente", "success");
            }).catch(function (response) {
                swal("Error", response.data.message, "error");
            });
        },
        edit(){
            var self = this;
            if (!this.validateSelectedItemsNumber()) {
                return;
            }
            var key = this.table.rows({selected: true}).ids()[0];
            this.$http.get('/api/cursos/' + key, {
                curricula: self.curricula.Curricula,
                escuela: self.escuela.escuela_id
            }).then(function (response) {
                this.item = response.data.item;
                this.editModal = true;
                this.editItemKey = this.item.Curso;
            }).catch(function (response) {
                swal('Error', response.data.message ? response.data.message : 'No se pudo cargar el elemento', 'error');
            });
        },
        update(){
            this.$http.patch('/lugar/' + this.editItemKey, {
                item: this.item
            }).then(function (response) {
                this.semestres.push(response.data.item);
                this.item = {};
                this.editModal = false;
                this.editItemKey = '';
                swal("Agregado", response.data.message ? response.data.message : "Elemento modificado correctamente", "success");
                this.semestres.splice(this.table.rows({selected: true}).toArray()[0][0], 1);
            }).catch(function (response) {
                swal("Error", response.data.message, "error");
            });
        },
        closeEditModal(){
            this.editItemKey = '';
            this.item = {};
        },
        show(){
            if (!this.validateSelectedItemsNumber()) {
                return;
            }
            var key = this.table.rows({selected: true}).ids()[0];
            this.$http.get('/lugar/' + key).then(function (response) {
                this.item = response.data.item;
                this.showModal = true;
            }).catch(function (response) {
                swal('Error', response.data.message ? response.data.message : 'No se pudo cargar el elemento', 'error');
            });
        },
        copy(){
            if (!this.validateSelectedItemsNumber()) {
                return;
            }
            var key = this.table.rows({selected: true}).ids()[0];
            this.$http.get('/lugar/' + key).then(function (response) {
                this.item = response.data.item;
                this.createModal = true;
            }).catch(function (response) {
                swal('Error', response.data.message ? response.data.message : 'No se pudo cargar el elemento', 'error');
            });
        },
        refresh(){
            this.$broadcast('refreshData');
        },
        validateSelectedItemsNumber(){
            var rows = this.table.rows({selected: true}).ids().length;
            if (rows == 0) {
                this.notify('warning', 'No permitido', 'Seleccione un campo a editar');
                return false;
            }
            if (rows > 1) {
                swal('No permitido', 'Solo puede editar un item a la vez', 'warning');
                return false;
            }
            return true;
        },
        deleteSelectedItems (){
            var self = this;
            swal({
                title: "¿Seguro que desea eliminar los elementos seleccionados?",
                text: "Esta operación no puede ser revertida",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                closeOnConfirm: false,
                showLoaderOnConfirm: true
            }, function () {
                self.$http.delete('', {
                    items: self.table.rows({selected: true}).ids().toArray()
                }).then(function () {
                    swal("Eliminado", "Operación completada", "success");
                    self.table.rows({selected: true}).remove().draw(false);
                }).catch(function (response) {
                    swal("Error", response.data.message, "error");
                });
            });
        }
    },
    events: {
        'tableData': function (data) {
            this.lugar = data;
        },
        'table': function (data) {
            this.table = data;
        }
    }
});