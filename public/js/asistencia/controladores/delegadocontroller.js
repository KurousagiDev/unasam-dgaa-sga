var app = angular.module("student", []);
app.controller("StudentCtrl",['$scope','$http',function ($scope,$http)
{

    var idx=0;
    $scope.objmax= {};
    $scope.alumnos = [];
    $scope.alumnoActual = {};

    $scope.vista = "formulario";
    $scope.botones ="noeditable";
    $scope.list = false;
    $scope.theme = true;
    $scope.mensaje = false;
    
       	$http({
        	method: 'GET',
        	url: 'delegcurso/None'
    	}).success(function (data) {
	        $scope.alumnos = data;
	        //setTimeout(function() {$('#delegado-uno').chosen();}, 10);
	    });

	$scope.listar = function(trab_id){
		$http({
        method: 'GET',
        url: 'alumno/'+trab_id,
        data:{
				'trab_id':trab_id
			}
		}).success(function (data) {
        $scope.alumnos = data;
        setTimeout(function() {$('[data-toggle="tooltip"]').tooltip();}, 10);
    });
	};

	$scope.topic = function(trab_id){
		if($scope.name.length===0){
			$scope.mensaje = true;
		}else{
			$http({
				method:'POST',
				url:'topic',
				data: {
					'trab_id':trab_id,
					'tp':$scope.name
			}
			}).success(function(data,status,headers,config){
				$scope.listar(trab_id);
				$scope.list = true;
				$scope.theme = false;
				$scope.mensaje = false;
			});
		}
	};

	$scope.listar_cambios = function(trab_id){
		$http({
        method: 'GET',
        url: 'topic/'+trab_id,
        data:{
				'trab_id':trab_id
			}
		}).success(function (data) {
        $scope.alumnos = data;
        setTimeout(function() {$('[data-toggle="tooltip"]').tooltip();}, 10);
    });
	};

	$scope.change = function(id,st,al){
			$http({
				method: 'PUT',
				url: 'alumno/'+id,
				data:{
					'id':id,
					'status':st
				}
			}).success(function(data,status,headers,config){
				$scope.listar_cambios(al);
			});
	};

	$scope.validate = function(id,sm,ec,gp,sc){
		$http({
			method:'POST',
			url:'alumno',
			data: {
				'id':id,
				'gp':gp,
				'sc':sc,
				'ec':ec,
				'sm':sm,
				'user':$scope.user,
				'pasw':$scope.pasw
			}
		}).success(function(data,status,headers,config){
		});
	};
}]);
/*
$scope.topic = function(id,sm,ec,gp,sc){
		if($scope.name.length===0){
			$scope.mensaje = true;
		}else{
			$scope.listar(id);
			$scope.list = true;
			$scope.theme = false;
			$scope.mensaje = false;
			$http({
				method:'POST',
				url:'topic',
				data: {
					'id':id,
					'gp':gp,
					'sc':sc,
					'ec':ec,
					'sm':sm,
					'tp':$scope.name
			}
			}).success(function(data,status,headers,config){
			});
		}
	};*/