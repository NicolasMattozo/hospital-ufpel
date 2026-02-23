<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogInternacao extends Model
{
    protected $table = 'log_internacao';
    protected $primaryKey = 'id_log';
    public $timestamps = false; // Preenchido via trigger

    // Model mostly used for reading
}
