var app = angular.module("course", []);
app.controller("CourseCtrl",['$scope','$http',function ($scope,$http)
{

    var idx=0;
    $scope.clases = [];
    $scope.datos = [];
    $scope.alumnos = [];
    $scope.cursos = [];
    $scope.asistentes = '';
    $scope.trabid = '';
    $scope.tipohora = '';

    $scope.clase_id = '';
    $scope.inlist = false;
    $scope.list = false;
    $scope.start = true;

    $scope.cursos = function(trab_id){
        $http({
        method: 'GET',
        url: '/asistencia/reporte',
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
        url: '/asistencia/reporte/'+trab_id,
        params:{
                'tipohora':tipo_hora,
                'cursop':cursop
            }
        }).success(function (data) {
            $scope.clases = data;
            $scope.trabid = trab_id;
            $scope.start = false;
            $scope.list = true;
        });
    };
	
	$scope.datos_asistencia = function(claseid,tipo_hora){
        $http({
            method: 'POST',
            url: '/asistencia/reporte',
            data:{
                'trab_id':$scope.trabid,
                'claseid':claseid
            }
        }).success(function (data) {
            $scope.datos = data;
            $scope.tipohora = tipo_hora;
            $scope.clase_id = claseid;
            $scope.lista_alumnos();
        });
    };

    $scope.lista_alumnos = function(){
        $http({
            method: 'PUT',
            url: '/asistencia/reporte/'+$scope.clase_id,
            data:{
                'tipohora':$scope.tipohora
            }
        }).success(function(data,status,headers,config){
            $scope.alumnos = data;
            idx = $scope.alumnos.length-1;
            $scope.asistentes = $scope.alumnos[idx].Numero;
            $scope.inlist = true;
        });
    };

    $scope.cambiar = function(){
        $scope.start = true;
        $scope.list = false;
        $scope.datos = [];
        $scope.alumnos = [];
        $scope.inlist = false;
    }

}]);