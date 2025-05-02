<?php

namespace ComunidadesCampesinas\Models;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;

class EstudianteComunidad extends Model
{
   protected $table = 'sga.estudiante_comunidad';
   protected $connection = 'sqlsrv';
   protected $fillable = ['alumno_id', 'comunidad_id', 'cohorte', 'observaciones'];

   public function alumno()
   {
      return $this->belongsTo(Alumno::class);
   }

   public function comunidad()
   {
      return $this->belongsTo(ComunidadCampesina::class);
   }

}
