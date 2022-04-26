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

elixir(function(mix) {
    // mix.scripts(['tutoria/trabajador/tutorados/index.js'], 'tutoria/js/trabajador/tutorados/index.js');
    mix.browserify('app/escuela/horario.js', 'public/js/app/escuela/horario.js');
});