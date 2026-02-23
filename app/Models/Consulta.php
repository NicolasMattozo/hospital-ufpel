<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $table = 'consulta';
    protected $primaryKey = 'id_consulta';
    public $timestamps = false;

    protected $fillable = [
        'data', 'hora', 'motivo', 'cpf_paciente'
    ];

    protected $casts = [
        'data' => 'date',
        'hora' => 'datetime:H:i'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'cpf_paciente', 'cpf');
    }

    public function triagem()
    {
        return $this->hasOne(Triagem::class, 'id_consulta', 'id_consulta');
    }

    public function receitas()
    {
        return $this->belongsToMany(Medicamento::class, 'e_receitado', 'id_consulta', 'id_medicamento', 'id_consulta', 'id_medicamento')
                    ->withPivot(['quantidade', 'frequencia', 'duracao_tratamento']); // Presumed extra fields in E_Receitado if any
    }

    
}
