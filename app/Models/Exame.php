<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exame extends Model
{
    protected $table = 'exame';
    protected $primaryKey = 'id_exame';
    public $timestamps = false;

    protected $fillable = [
        'cpf_paciente', 'cpf_medico', 'laudo', 'tipo', 'data', 'resultado'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'cpf_paciente', 'cpf');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'cpf_medico', 'cpf');
    }
}
