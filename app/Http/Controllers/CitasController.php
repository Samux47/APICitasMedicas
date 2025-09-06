<?php

namespace App\Http\Controllers;

use App\Models\Citas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class CitasController extends Controller
{
    /**
     * Mostrar todas las citas
     */
    public function index()
    {
         $cita = Citas::all();
        return response()->json($cita);
    }

    /**
     * Crear una nueva cita
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'nombre_paciente' => 'required|string|max:100',
            'nombre_medico' => 'required|string|max:100',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'estado' => 'required|in:programada,cancelada, ',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $cita = Citas::create($validator->validated());
        return response()->json($cita, 201);
    }

    /**
     * Mostrar una cita específica
     */
    public function show($id)
    {
        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['mensaje' => 'Cita no encontrado'], 404);
        }

        return response()->json($cita);
    }

    /**
     * Actualizar una cita existente
     */
    public function update(Request $request, $id)
    {
        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['mensaje' => 'Cita no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre_paciente' => 'sometimes|string|max:100',
            'nombre_medico'   => 'sometimes|string|max:100',
            'fecha'           => 'sometimes|date',
            'hora'            => 'sometimes|date_format:H:i',
            'estado'          => 'sometimes|in:programada,cancelada,atendida',
        ]);

        $cita->update($validated);

        return response()->json($cita, 200);
    }

    /**
     * Eliminar una cita
     */
     public function destroy($id)
    {
        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['mensaje' => 'Citas no encontrado'], 404);
        }

        $cita->delete();

        return response()->json(['message' => 'Cita eliminado correctamente'], 200);
    }
}
