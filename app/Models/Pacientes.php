<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pacientes extends Model
{
    use HasFactory;

    protected $table = 'pacientes';

    protected $fillable = [
        'nombre',
        'apellido',
        'documento', 
        'edad',
        'fecha_nacimiento',
        'email',
        'telefono',
        'direccion',
        'eps',              
        'tipo_sangre',      
       
    ];

    // Un paciente puede tener muchas citas
    public function pacientes()
    {
        return $this->hasMany(Pacientes::class);
    }
}
