var app = angular.module("course", []);
app.controller("CourseCtrl",['$scope','$http',function ($scope,$http)
{

    var idx=0;
    $scope.objmax= {};
    $scope.trabajadores = [];
    $scope.clases = [];
    $scope.cursoActual = {};

    $scope.vista = "formulario";
    $scope.botones ="noeditable";
    $scope.inlist = false;
    $scope.mensaje = false;
    
    $http({
        method: 'GET',
        url: 'recupera/None'

    }).success(function (data) {
        $scope.trabajadores = data;
    });

    $scope.lista_clases = function(){
        $http({
        method: 'POST',
        url: 'recupera',
        data:{
                'trab_id':$scope.trabid
            }
        }).success(function (data) {
            $scope.clases = data;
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