<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicos extends Model
{
    use HasFactory;

    protected $table = 'medicos';

    protected $fillable = [
        'nombre',
        'apellido', 
        'documento',
        'especialidad',
        'telefono',
        'email',
        'consultorio',
        'ciudad',
        
    ];

    // Un médico puede tener muchas citas
    public function medicos()
    {
        return $this->hasMany(Medicos::class);
    }
}