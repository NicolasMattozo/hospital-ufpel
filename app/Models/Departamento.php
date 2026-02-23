<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $table = 'departamento';
    protected $primaryKey = 'id_departamento';
    public $timestamps = false;

    protected $fillable = [
        'nome' // Adicione The other fields if necessary
    ];

    public function enfermarias()
    {
        return $this->hasMany(Enfermaria::class, 'id_departamento', 'id_departamento');
    }

    public function medicos()
    {
        return $this->hasMany(Medico::class, 'id_departamento', 'id_departamento');
    }
}
