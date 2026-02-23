<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $table = 'medico';
    protected $primaryKey = 'cpf';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cpf', 'crm', 'id_departamento'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'cpf', 'cpf');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id_departamento');
    }

    public function especialidades()
    {
        return $this->belongsToMany(Especialidade::class, 'e_especializado', 'cpf', 'id_especialidade', 'cpf', 'id_especialidade');
    }
}
