<?php

namespace App\Models\Sga;

use App\CursoProgramado;
use Illuminate\Database\Eloquent\Model;

class Silabo extends Model
{
    protected $table = 'sga.silabos';
    protected $connection = 'sqlsrv';
    //protected $dateFormat = 'Y-m-d H:i:s.u';

    protected $casts = [
        'valido' => 'boolean'
    ];

    protected $hidden = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'CursoProgramado', 'investigacion', 'responsabilidad', 'consejeria', 'duracion_id', 'sumilla_id', 'fecha_creacion', 'fecha_validacion'
    ];

    public function sumilla()
    {
        return $this->belongsTo(Sumilla::class);
    }

    public function unidades()
    {
        return $this->hasMany(Unidad::class);
    }

    public function bibliografias()
    {
        return $this->hasMany(Bibliografia::class);
    }

    public function libros()
    {
        return $this->hasMany(Bibliografia::class)->where('tipoReferencia', 'libro');
    }

    public function paginas()
    {
        return $this->hasMany(Bibliografia::class)->where('tipoReferencia', 'paginaweb');
    }

    public function curso_programado()
    {
        return $this->belongsTo(CursoProgramado::class, 'CursoProgramado', 'CursoProgramado');
    }

    public function duracion()
    {
        return $this->belongsTo(Duracion::class);
    }
}
