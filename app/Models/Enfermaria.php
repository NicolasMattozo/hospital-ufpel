<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermaria extends Model
{
    protected $table = 'enfermaria';
    protected $primaryKey = 'id_enfermaria';
    public $timestamps = false;

    protected $fillable = [
        'id_departamento', 'capacidade'
    ];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id_departamento');
    }

    public function enfermeiros()
    {
        return $this->hasMany(Enfermeiro::class, 'id_enfermaria', 'id_enfermaria');
    }

    public function internacoes()
    {
        return $this->hasMany(Internacao::class, 'id_enfermaria', 'id_enfermaria');
    }
}
