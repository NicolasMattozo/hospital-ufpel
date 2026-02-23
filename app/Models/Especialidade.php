<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidade extends Model
{
    protected $table = 'especialidade';
    protected $primaryKey = 'id_especialidade';
    public $timestamps = false;

    protected $fillable = [
        'nome_especialidade'
    ];

    public function getNomeAttribute()
    {
        return $this->nome_especialidade;
    }

    public function setNomeAttribute($value)
    {
        $this->attributes['nome_especialidade'] = $value;
    }

    public function medicos()
    {
        // Many-to-Many relationship mapping E_Especializado table
        return $this->belongsToMany(Medico::class, 'e_especializado', 'id_especialidade', 'cpf_medico', 'id_especialidade', 'cpf');
    }
}
