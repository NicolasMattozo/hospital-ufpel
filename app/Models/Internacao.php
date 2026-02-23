<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internacao extends Model
{
    protected $table = 'internacao';
    protected $primaryKey = 'id_internacao';
    public $timestamps = false; // Using legacy struct

    protected $fillable = [
        'id_enfermaria', 'cpf_enfermeiro', 'cpf_paciente', 'data_prev_alta', 'motivo', 'data_entrada'
    ];

    protected $casts = [
        'data_prev_alta' => 'datetime'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'cpf_paciente', 'cpf');
    }

    public function enfermeiro()
    {
        return $this->belongsTo(Enfermeiro::class, 'cpf_enfermeiro', 'cpf');
    }

    public function enfermaria()
    {
        return $this->belongsTo(Enfermaria::class, 'id_enfermaria', 'id_enfermaria');
    }
}
