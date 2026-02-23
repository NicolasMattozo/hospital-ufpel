<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    protected $table = 'pessoa';
    protected $primaryKey = 'cpf';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cpf', 'nome', 'rg', 'data_nascimento', 'sexo', 'endereco', 'email'
    ];

    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'cpf', 'cpf');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'cpf', 'cpf');
    }

    public function enfermeiro()
    {
        return $this->hasOne(Enfermeiro::class, 'cpf', 'cpf');
    }

    public function telefones()
    {
        return $this->hasMany(PessoaTelefone::class, 'cpf', 'cpf');
    }
}
