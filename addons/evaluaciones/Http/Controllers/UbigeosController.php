<?php

namespace Evaluacion\Http\Controllers;

use App\Departamento;
use Evaluacion\Models\ActualizacionDatos;
use Evaluacion\Models\EntregaDatosMoviles;
use Evaluacion\Models\RenovacionDatosMoviles;
use Evaluacion\Models\Ubigeo;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class UbigeosController extends Controller
{
    public function departamentos()
    {
        $departamentos = Ubigeo::departamentos()->get();
        $departamentos = $this->convierteModelosAObjeto($departamentos);
        return $departamentos;
    }
    public function provincias($departamento)
    {
        $departamento = decode($departamento);
        $provincias = Ubigeo::provincias()->where('departamento', $departamento)->get();
        $provincias = $this->convierteModelosAObjeto($provincias);
        return $provincias;
    }
    public function distritos($provincia)
    {
        $provincia = decode($provincia);
        $distritos = Ubigeo::distritos()->where('provincia', $provincia)->get();
        $distritos = $this->convierteModelosAObjeto($distritos);
        return $distritos;
    }
    public function localidades($distrito)
    {
        $distrito = decode($distrito);
        $localidades = Ubigeo::localidades()->where('distrito', $distrito)->get();
        $localidades = $this->convierteModelosAObjeto($localidades);
        return $localidades;
    }

}
