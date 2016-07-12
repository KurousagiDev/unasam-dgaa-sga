<?php

namespace App\Http\Controllers;

use App\User;
use DB;
use Illuminate\Http\Request;

use App\Http\Requests;


class TestController extends Controller
{
    public function test()
    {

        $usuarios = DB::connection('sqlsrv')->table('Usuario')->where('Nivelito', '2')->get();
        foreach ($usuarios as $usuario) {
            $user = User::create([
                'username' => trim($usuario->Usuario),
                'password' => trim($usuario->Password),
                'nivel' => 2,
                'NombreCompleto' => trim($usuario->NombreCompleto),
                'created_at' => '2016-05-05',
                'updated_at' => '2016-05-05'
            ]);
            $user->departamentos()->attach($usuario->Departamento);
        }


       // return view('test', compact('cursos', 'silabos'));
    }
}
