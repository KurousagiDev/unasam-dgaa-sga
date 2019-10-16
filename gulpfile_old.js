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
    mix.scripts(['jquery.min.js', 'fastclick.min.js', 'bootstrap.min.js', 'nifty.min.js', 'vue.js', 'vue-resource.js', 'vue-validator.js', 'pages/general.js'], 'public/js/main.js')
        .styles(['fonts.css', 'bootstrap.min.css', 'nifty.css','plugins/labelauty.css'], 'public/css/main.css');

});






