<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'paciente';
    protected $primaryKey = 'cpf';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cpf', 'tipo_sanguineo', 'historico_doencas'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'cpf', 'cpf');
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'cpf_paciente', 'cpf');
    }

    public function triagens()
    {
        return $this->hasManyThrough(Triagem::class, Consulta::class, 'cpf_paciente', 'id_consulta', 'cpf', 'id_consulta');
    }

    public function internacoes()
    {
        return $this->hasMany(Internacao::class, 'cpf_paciente', 'cpf');
    }

    public function exames()
    {
        return $this->hasMany(Exame::class, 'cpf_paciente', 'cpf');
    }
}
