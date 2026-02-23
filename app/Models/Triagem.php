<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Triagem extends Model
{
    protected $table = 'triagem';
    protected $primaryKey = 'id_consulta';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_consulta', 'urgencia', 'frequencia_cardiaca', 'pressao_arterial', 'cpf_paciente'
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta', 'id_consulta');
    }
}
