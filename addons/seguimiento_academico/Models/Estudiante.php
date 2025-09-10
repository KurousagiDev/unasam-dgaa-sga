<?php

namespace SeguimientoAcademico\Models;

use App\Alumno;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
   protected $connection = 'sqlsrv';
   protected $table = 'Alumno';

   public function escuela()
   {
      return $this->belongsTo(Escuela::class, 'Escuela', 'Escuela');
   }

   public function estudianteComunidad()
   {
      return $this->hasOne(EstudianteComunidad::class, 'alumno_id', 'id');
   }

   public function rendimiento()
   {
      return $this->hasMany(Rendimiento::class, 'Alumno', 'Alumno');
   }

   // Método para obtener cohorte (de comunidad o de ingreso)
   public function getCohorteAttribute()
   {
      $estudianteComunidad = $this->estudianteComunidad()->first();
      return $estudianteComunidad ? $estudianteComunidad->cohorte : $this->SemestreIngreso;
   }
}
