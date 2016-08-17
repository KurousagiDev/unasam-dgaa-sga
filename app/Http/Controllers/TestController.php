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
        return view('test', compact('cursos', 'silabos'));
    }
}
