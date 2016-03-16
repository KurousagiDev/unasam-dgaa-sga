$('#ficha-wizard').bootstrapWizard({
    tabClass: 'wz-steps',
    nextSelector: '.next',
    previousSelector: '.previous',
    onTabClick: function (tab, navigation, index) {
        return false;
    },
    onInit: function () {
        $('#ficha-wizard').find('.finish').hide().prop('disabled', true);
    },
    onTabShow: function (tab, navigation, index) {
        var $total = navigation.find('li').length;
        var $current = index + 1;
        var $percent = (index / $total) * 100;
        var margin = (100 / $total) / 2;
        $('#ficha-wizard').find('.progress-bar').css({width: $percent + '%', 'margin': 0 + 'px ' + margin + '%'});

        navigation.find('li:eq(' + index + ') a').trigger('focus');


        // If it's the last tab then hide the last button and show the finish instead
        if ($current >= $total) {
            $('#ficha-wizard').find('.next').hide();
            $('#ficha-wizard').find('.finish').show();
            $('#ficha-wizard').find('.finish').prop('disabled', false);
        } else {
            $('#ficha-wizard').find('.next').show();
            $('#ficha-wizard').find('.finish').hide().prop('disabled', true);
        }
    },
    onNext: function () {
        /* isValid = null;
         $('#ficha-wizard-form').bootstrapValidator('validate');
         if(isValid === false)return false;*/
    }
});

import familiares from '../components/composicionFamiliar.vue';
import ingresofamiliar from '../components/ingresoFamiliar.vue';
import saludfamiliar from '../components/saludFamiliar.vue';

new Vue({
    el: '#ficha',
    components: {familiares, saludfamiliar, ingresofamiliar},
    ready: function () {
        $.niftyNav('collapse');
        this.datepicker('#fecha_ingreso_comedor');
        this.datepicker('#fecha_ingreso_universidad');
        this.datepicker('#fecha_nacimiento');
    },
    data: {
        familiares_directos: [{
            nombre_completo: '',
            parentesco: '',
            lugar_nacimiento: '',
            edad: '',
            estado_civil: 'Soltero',
            grado_instruccion: 'Secundaria',
            ocupacion: '',
            centro_trabajo: '',
            ingresos: ''
        }],
        familiares_estudiante: [{
            nombre_completo: '',
            parentesco: '',
            lugar_nacimiento: '',
            edad: '',
            estado_civil: 'Soltero',
            grado_instruccion: 'Secundaria',
            ocupacion: '',
            centro_trabajo: '',
            ingresos: ''
        }],
        situacion_economica: {
            dependencia_economica: [{
                parentesco: 'Padre',
                ocupacion: '',
                ingreso: ''
            }, {
                parentesco: 'Madre',
                ocupacion: '',
                ingreso: ''
            }],
            observaciones: '',
            trabajo_estable: 1,
            trabajo_eventual: 0,
            trabajo: '',
            lugar: '',
            ingreso: 0,
            observacion_trabajo: '',
            lugar_alimentos: '',
            pension: 0
        },
        situacion_salud: {
            salud_familiar: [{
                enfermedad: '',
                parentesco: 'Padre',
                lugar_atencion: '',
                gastos_tratamiento: ''
            }]
        }
    },
    methods: {
        datepicker: function (field) {
            $(field).datepicker({
                language: "es"
            });
        }
    }
});