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
/*
elixir(function(mix) {
    // mix.scripts(['tutoria/trabajador/tutorados/index.js'], 'tutoria/js/trabajador/tutorados/index.js');
    mix.browserify('app/escuela/horario.js', 'public/js/app/escuela/horario.js');
});


elixir(function(mix) {
    mix.scripts(['jquery.min.js', 'fastclick.min.js', 'bootstrap.min.js', 'nifty.min.js', 'vue.js', 'vue-resource.js', 'vue-validator.js', 'pages/general.js'], 'public/js/main.js')
        .styles(['fonts.css', 'bootstrap.min.css', 'nifty.css', 'plugins/labelauty.css'], 'public/css/main.css');

});

elixir(function(mix) {
    mix.browserify('pages/notas.js', 'public/js/nota.js')
        .browserify('pages/notas2.js', 'public/js/nota2.js');
     
});*/

elixir(function(mix) {
    mix.browserify('pages/docente.js', 'public/js/docente.js');
});