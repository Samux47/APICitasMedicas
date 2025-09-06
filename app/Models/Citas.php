<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citas extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
    'nombre_paciente', 
    'nombre_medico',   
    'fecha',
    'hora',
    'estado',
];

    // Un médico puede tener muchas citas
    public function citas()
    {
        return $this->hasMany(Citas::class);
    }
}
