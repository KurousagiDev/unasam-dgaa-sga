var app = angular.module("course", []);
app.controller("CourseCtrl",['$scope','$http',function ($scope,$http)
{

    var idx=0;
    $scope.objmax= {};
    $scope.cursos = [];
    $scope.cursoActual = {};
    $scope.delegados = [];
    $scope.delegadoid = "";

    $scope.tipohoraseleccionada = "";
    $scope.idcursoprogramadoseleccionada = "";
    $scope.inlist = false;
    $scope.mensaje = false;
    
    $http({
        method: 'GET',
        url: 'curso'

    }).success(function (data) {
        $scope.cursos = data;
    });

    $scope.lista_delegado = function(id_trab,tipohora,cursop){
        $http({
        method: 'GET',
        url: 'delegcurso/'+id_trab,
        params:{
                'trab_id':id_trab,
                'tipohora':tipohora,
                'cursop':cursop
            }
        }).success(function (data) {
            $scope.delegados = data;
            $scope.tipohoraseleccionada = tipohora;
            $scope.idcursoprogramadoseleccionada = cursop;
            //setTimeout(function() {$('[data-toggle="tooltip"]').tooltip();}, 10);
        });
        $scope.inlist = true;
    };
	
	$scope.listar = function(id){
		$http({
        method: 'GET',
        url: 'curso/'+id,
        data:{
				'id':id
			}
    }).success(function (data) {
        $scope.cursos = data;
        //$scope.inlist = true;
    });
	};

    $scope.listacursos = function(id_trab){
        $http({
        method: 'POST',
        url: 'delegcurso',
        data:{
                'id_trab':id_trab
            }
    }).success(function (data) {
        $scope.cursos = data;
        $scope.inlist = true;
    });
    };

    $scope.delegado = function(){
        $http({
            method: 'POST',
            url: 'curso',
            data:{
                'dele':$scope.delegadoid,
                'subdele':$scope.subdelegadoid,
                'tipohora':$scope.tipohoraseleccionada,
                'cursoprogramado':$scope.idcursoprogramadoseleccionada
            }
        }).success(function(data,status,headers,config){
            $scope.mensaje = true;
            $.niftyNoty({
                type:'success',
                container:'floating',
                title:'Se Guardó Correctamente',
                message:'',
                closeBtn: true,
                timer: 3000
            });
        });
    };

}])
.directive("select2", function ($timeout, $parse) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs) {
                $timeout(function () {
                    element.select2();
                    element.select2Initialized = true;
                });

                var refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.trigger('change');
                    });
                };

                var recreateSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.select2('destroy');
                        element.select2();
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);

                if (attrs.ngOptions) {
                    var list = attrs.ngOptions.match(/ in ([^ ]*)/)[1];
                    // watch for option list change
                    scope.$watch(list, recreateSelect);
                }

                if (attrs.ngDisabled) {
                    scope.$watch(attrs.ngDisabled, refreshSelect);
                }
            }
        };
    });