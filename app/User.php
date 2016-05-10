<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'nivel', 'password',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */

    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * User casts
     *
     * @var array
     */
    protected $casts = [
        'nivel' => 'integer'
    ];

    /**
     * Retorna los roles del usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany(\App\Role::class);
    }


    /**
     * Retorna si el modelo es un administrador
     *
     * @return bool
     */
    public function administrador()
    {
        return $this->roles->contains('id', '15');
    }
}
