<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermeiro extends Model
{
    protected $table = 'enfermeiro';
    protected $primaryKey = 'cpf';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cpf', 'coren', 'id_enfermaria'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'cpf', 'cpf');
    }

    public function enfermaria()
    {
        return $this->belongsTo(Enfermaria::class, 'id_enfermaria', 'id_enfermaria');
    }
}
