<?php

namespace App\Http\Controllers;

use App\Alumno;
use Illuminate\Support\Facades\DB;
use Mail;
use Illuminate\Http\Request;

use App\Http\Requests;

class MailtestController extends Controller
{
    public function send()
    {
        Mail::send('mail.welcome_message', [], function ($message) {
            $message->from('ogeunasamoficial@gmail.com', 'Oficina General de Estudios UNASAM');

            $message->to('jorgecarbajulca@gmail.com')->subject('Bienvenido(a) al ciclo 2016-1');
        });

        /*  $emails = DB::connection('sqlsrv')->select("SELECT DISTINCT A.Email FROM Rendimiento R INNER JOIN Alumno A ON R.Alumno = A.Alumno WHERE R.Semestre = '2016-1' AND A.Email != ''");
         foreach ($emails as $email) {
             Mail::send('errors.403', [], function ($message) use ($email) {
                 $message->from('ogeunasamoficial@gmail.com', 'Oficina General de Estudios UNASAM');

                 $message->to($email->Email);
             });
         };
 */
    }
}
