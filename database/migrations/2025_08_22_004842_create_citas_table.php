<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_paciente', 100);
            $table->string('nombre_medico', 100);
            $table->date('fecha');         // fecha de la cita
            $table->time('hora');          // hora de la cita
            $table->string('estado', 50);  // estado (pendiente, confirmada, cancelada)
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};



