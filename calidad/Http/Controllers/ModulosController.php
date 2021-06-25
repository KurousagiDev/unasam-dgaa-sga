<?php

namespace Calidad\Http\Controllers;

use Illuminate\Http\Request;

class ModulosController extends Controller
{
    public function resolve($modulo)
    {
        return view('calidad.' . $modulo . '.index');
    }
  public function resolveDetail($modulo, $id)
    {
        return view('calidad.' . $modulo . '.show', compact('id'));
    }
  public function resolveChild($modulo, $child)
    {
        return view('calidad.' . $modulo . '.' . $child);
    }

}
