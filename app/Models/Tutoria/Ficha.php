<?php

namespace App\Models\Tutoria;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'tutoria.fichas';

    protected $fillable = [
        'tutorado_id', 'persona_contacto', 'telefono_contacto', 'hermanos', 'lugar_nacimiento', 'observaciones'
    ];
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    public function familiares()
    {
        return $this->hasMany(Familiar::class);
    }


    public function apoyo_familiar()
    {
        return $this->belongsToMany(ApoyoFamiliar::class, 'tutoria.ficha_apoyo_familiar', 'ficha_id', 'apoyo_familiar_id');
    }

    public function desarrollo_personal()
    {
        return $this->belongsToMany(DesarrolloPersonal::class, 'tutoria.ficha_desarrollo_personal', 'ficha_id', 'desarrollo_personal_id');
    }

    public function habitos_estudio()
    {
        return $this->belongsToMany(HabitoEstudio::class, 'tutoria.ficha_habito_estudio', 'ficha_id', 'habito_estudio_id');
    }

    public function pasatiempos()
    {
        return $this->belongsToMany(Pasatiempo::class, 'tutoria.ficha_pasatiempo');
    }

    public function razones_estudio()
    {
        return $this->belongsToMany(RazonEstudio::class, 'tutoria.ficha_razon_estudio', 'ficha_id', 'razon_estudio_id');
    }

    public function riesgos_aprendizaje()
    {
        return $this->belongsToMany(RiesgoAprendizaje::class, 'tutoria.ficha_riesgo_aprendizaje', 'ficha_id', 'riesgo_aprendizaje_id');
    }

    public function tutorado()
    {
        return $this->belongsTo(Tutorado::class);
    }
}
