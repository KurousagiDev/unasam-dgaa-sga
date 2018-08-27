var elixir = require('laravel-elixir');
require('laravel-elixir-vueify');
/*
 |--------------------------------------------------------------------------
 | Elixir Asset Management
 |--------------------------------------------------------------------------
 |
 | Elixir provides a clean, fluent API for defining some basic Gulp tasks
 | for your Laravel application. By default, we are compiling the Sass
 | file for our application, as well as publishing vendor resources.
 |
 */

elixir(function (mix) {
    mix.scripts(['datatables/jquery.datatables.js', 'datatables/dataTables.bootstrap.js', 'datatables/dataTables.responsive.min.js',
            'datatables/buttons/datatables.buttons.js', 'datatables/buttons/buttons.colVIs.js', 'datatables/buttons/buttons.html5.min.js', 'datatables/buttons/buttons.print.js',
            'datatables/buttons/buttons.flash.js', 'datatables/select.js'], 'public/js/plugins/datatables.js')
        .styles(['datatables/datatables.css', 'datatables/datatables.responsive.css', 'datatables/select.css'
            , 'datatables/buttons/buttons.datatables.css'
        ], 'public/css/plugins/datatables.css');

    /**
     * Scripts y estilos generales
     */
    mix.scripts(['jquery.min.js', 'fastclick.min.js', 'bootstrap.min.js', 'nifty-2.9.js', 'vue.js', 'vue-resource.js', 'vue-validator.js', 'pages/general.js','plugins/labelauty.js'], 'public/js/main.js')
        .styles(['fonts.css', 'bootstrap.min.css', 'nifty-2.9.css','plugins/labelauty.css', 'addons.css'], 'public/css/main.css');

    /**
     * Plugins
     */

    mix.styles(['plugins/bootstrap-datepicker.css'], 'public/css/plugins/wizard_components.css')
        .scripts(['plugins/bootstrap.wizard.js', 'plugins/bootstrap-datepicker.js'], 'public/js/plugins/wizard_components.js');
    /**
     * Scripts por página
     */
    mix.browserify('pages/ficha.js', 'public/js/ficha.js')
        .browserify('pages/docente.js', 'public/js/docente.js')
        .browserify('pages/trabajador.js', 'public/js/trabajador.js')
        .browserify('pages/notas.js', 'public/js/nota.js')
        .browserify('pages/notas2.js', 'public/js/nota2.js')
        .browserify('pages/ficha_admin.js', 'public/js/ficha_admin.js')
        .browserify('app/escuela/horario.js', 'public/js/app/escuela/horario.js');
      //  .browserify('pages/matricula.js', 'public/js/matricula.js')
     //   .browserify('pages/matriculacursos.js', 'public/js/pages/matriculacursos.js');
       //.browserify('app/maestros/modulo.js', 'public/js/app/maestros/modulo.js');

    /**
     * Maestros
     //  */
  //  mix.browserify('app/maestros/sondeos.js', 'public/js/app/maestros/sondeos.js');
    //   mix.browserify('app/maestros/lugar.js', 'public/js/app/maestros/lugar.js');
    //  mix.browserify('app/maestros/cursos.js', 'public/js/app/maestros/cursos.js');
   /* mix.browserify('app/maestros/sondeo.js', 'public/js/app/maestros/sondeo.js');
    mix.browserify('app/maestros/pregunta.js', 'public/js/app/maestros/pregunta.js');
    mix.browserify('app/maestros/respuesta.js', 'public/js/app/maestros/respuesta.js');
*/
    /**
     * Versiones
     */

    mix.version(['js/main.js', 'js/plugins/datatables.js', 'css/main.css', 'css/plugins/datatables.css',
        'js/ficha.js', 'js/docente.js', 'js/trabajador.js', 'js/nota.js','js/ficha_admin.js']);
});






