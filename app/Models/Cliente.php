<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;


    protected $table = 'clientes';


    protected $fillable = [
        'nome_razao',
        'cpf_cnpj',
        'tipo_pessoa',
        'data_cadastro',
    ];


    protected $casts = [
        'data_cadastro' => 'datetime',
    ];



    /**
     * 
     * @return HasMany
     */
    public function enderecos(): HasMany
    {
        return $this->hasMany(Endereco::class, 'cliente_id');
    }

    /**
     * 
     * @return HasMany
     */
    public function contatos(): HasMany
    {
        return $this->hasMany(Contato::class, 'cliente_id');
    }
}