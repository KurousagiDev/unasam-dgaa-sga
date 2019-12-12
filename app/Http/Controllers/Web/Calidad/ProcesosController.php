<?php

namespace App\Http\Controllers\Web\Calidad;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ProcesosController extends Controller
{
    public function index()
    {
        return view('calidad.procesos.index');
    }
}
