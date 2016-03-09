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
    mix.scripts(['datatables/jquery.datatables.js', 'datatables/datatables.bootstrap.js', 'datatables/datatables.responsive.min.js'], 'public/js/plugins/datatables.js')
        .styles(['datatables/datatables.css', 'datatables/datatables.responsive.css'], 'public/css/plugins/datatables.css');

    /**
     * Scripts y estilos generales
     */
    mix.scripts(['jquery.min.js', 'fastclick.min.js', 'bootstrap.min.js', 'nifty.min.js'], 'public/js/main.js')
        .styles(['fonts.css', 'bootstrap.min.css', 'nifty.min.css', 'font-awesome.min.css', 'animate.css'], 'public/css/main.css');

    /**
     * Plugins
     */

    /**
     * Scripts por página
     */


    /**
     * Versiones
     */

    mix.version(['js/main.js', 'js/plugins/datatables.js', 'js/pages/matriculacursos.js', 'css/main.css', 'css/plugins/datatables.css']);
});
