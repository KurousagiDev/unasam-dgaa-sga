var app = angular.module("course", []);
app.controller("CourseCtrl",['$scope','$http',function ($scope,$http)
{

    var idx=0;
    $scope.asistencia = [];
    $scope.datos = [];
    $scope.alumnos = [];
    $scope.cursos = [];
    $scope.totales = [];
    $scope.subtotales = [];
    $scope.matriculados = '';
    $scope.trabid = '';
    $scope.tipohora = '';
    $scope.sesiones = '';

    $scope.clase_id = '';
    $scope.inlist = true;
    $scope.list = false;
    $scope.start = true;

    $scope.cantsesion = 0;
    $scope.counter = Array;
    $scope.valor = 0;

    $scope.cursos = function(trab_id){
        $http({
        method: 'GET',
        url: '/asistencia/consolidado',
        params:{
                'trab_id':trab_id
            }
        }).success(function (data) {
            $scope.cursos = data;
        });
    };

    $scope.lista_clases = function(trab_id,tipo_hora,cursop){
        $http({
        method: 'GET',
        url: '/asistencia/consolidado/'+trab_id,
        params:{
                'tipohora':tipo_hora,
                'cursop':cursop
            }
        }).success(function (data) {
            $scope.alumnos = data;
            $scope.trabid = trab_id;
            $scope.datos_asistencia(cursop,tipo_hora);
            $scope.asistencias(cursop,tipo_hora);
            $scope.contador(cursop,tipo_hora);
            idx = $scope.alumnos.length-1;
            $scope.matriculados = $scope.alumnos[idx].Numero;
        });
    };

    $scope.contador = function(cursop,tipo_hora){
        $http({
            method: 'GET',
            url: '/asistencia/consolidado/create',
            params:{
                'cursop':cursop,
                'tipohora':tipo_hora
            }
        }).success(function (data) {
            $scope.totales = data;
        });
    }
	
	$scope.datos_asistencia = function(cursop,tipo_hora){
        $http({
            method: 'POST',
            url: '/asistencia/consolidado',
            data:{
                'trab_id':$scope.trabid,
                'cursop':cursop,
                'tipohora':tipo_hora
            }
        }).success(function (data) {
            $scope.datos = data;
            $scope.tipohora = tipo_hora;
            //$scope.clase_id = claseid;
            $scope.sesiones = $scope.datos[0].sesiones;
            $scope.cantsesion = parseInt($scope.sesiones)*16+2;
        });
    };

    $scope.asistencias = function(cursop,tipo_hora){
        $http({
            method: 'PUT',
            url: '/asistencia/consolidado/'+tipo_hora,
            data:{
                'cursop':cursop
            }
        }).success(function(data,status,headers,config){
            $scope.asistencia = data;
            $scope.total(cursop,tipo_hora);
            //$scope.inlist = true;
        });
    };

    $scope.total = function(cursop,tipo_hora){
        $http({
            method: 'GET',
            url: '/asistencia/reporte/create',
            params:{
                'cursop':cursop,
                'tipohora':tipo_hora
            }
        }).success(function (data) {
            $scope.subtotales = data;
        });
        $scope.list = true;
        $scope.start = false;
    };

    $scope.cambiar = function(){
        $scope.start = true;
        $scope.list = false;
        //$scope.datos = [];
        //$scope.alumnos = [];
        //$scope.inlist = false;
    }

}]);