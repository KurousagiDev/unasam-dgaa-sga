<?php

namespace App\Http\Controllers\Web\Resolucion;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ResolucionController extends Controller
{
    public function create()
    {
        return view('app.resolucion.create');
    }
}
