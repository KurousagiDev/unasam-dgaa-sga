(function e(t,n,r){function s(o,u){if(!n[o]){if(!t[o]){var a=typeof require=="function"&&require;if(!u&&a)return a(o,!0);if(i)return i(o,!0);var f=new Error("Cannot find module '"+o+"'");throw f.code="MODULE_NOT_FOUND",f}var l=n[o]={exports:{}};t[o][0].call(l.exports,function(e){var n=t[o][1][e];return s(n?n:e)},l,l.exports,e,t,n,r)}return n[o].exports}var i=typeof require=="function"&&require;for(var o=0;o<r.length;o++)s(r[o]);return s})({1:[function(require,module,exports){
'use strict';

new Vue({
    el: '#ficha_index',
    ready: function ready() {
        $.niftyNav('collapse');
    },
    data: {},
    methods: {
        aprobar: function aprobar(ficha) {
            this.$http.patch('ficha/' + ficha, {
                estado: 'Aprobado'
            }).then(function () {
                this.notify('success', 'Completado', 'La ficha fue aprobada.');
                $("#ficha" + ficha).attr('class', 'success');
            }).catch(function (response) {
                this.notify('danger', 'Error', response.data.message);
            });
        },
        denegar: function denegar(ficha) {
            this.$http.patch('ficha/' + ficha, {
                estado: 'Denegado'
            }).then(function () {
                this.notify('success', 'Completado', 'La ficha fue denegada.');
                $("#ficha" + ficha).attr('class', 'danger');
            }).catch(function (response) {
                this.notify('danger', 'Error', response.data.message);
            });
        }
    }
});

},{}]},{},[1]);

//# sourceMappingURL=ficha_admin.js.map
