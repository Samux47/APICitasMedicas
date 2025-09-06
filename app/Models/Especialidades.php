<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidades extends Model
{
    use HasFactory;

    protected $table = 'especialidades';

    protected $fillable = [
    'nombre_paciente',
    'descripcion_paciente',
];

    // Un médico puede tener muchas especialidades
    public function especialidades()
    {
        return $this->hasMany(Especialidades::class);
    }
}
