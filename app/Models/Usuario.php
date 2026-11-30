<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $table = 'usuarios';


    protected $fillable = [
        'nome',
        'login_email',
        'senha_hash',
        'cargo',
        'status_ativo',
    ];


    protected $hidden = [
        'senha_hash',
    ];


    protected $casts = [
        'status_ativo' => 'boolean',
    ];


    public function getAuthPassword()
    {
        return $this->senha_hash;
    }
}