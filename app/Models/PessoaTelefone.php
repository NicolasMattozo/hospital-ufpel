<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PessoaTelefone extends Model
{
    protected $table = 'pessoa_telefone';
    public $timestamps = false;
    // Assuming no single primary key or composite key handling isn't natively supported by Eloquent 
    // without third-party packages, we will just use it for relations
    
    protected $fillable = [
        'cpf', 'Telefone'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'cpf', 'cpf');
    }
}
