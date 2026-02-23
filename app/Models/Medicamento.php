<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $table = 'medicamento';
    protected $primaryKey = 'id_medicamento';
    public $timestamps = false;

    protected $fillable = [
        'fabricante', 'principio_ativo', 'dosagem'
    ];

    public function receitas()
    {
        return $this->belongsToMany(Consulta::class, 'e_receitado', 'id_medicamento', 'id_consulta', 'id_consulta', 'id_medicamento');
    }
}
