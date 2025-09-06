<?php

namespace App\Http\Controllers;

use App\Models\Pacientes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PacientesController extends Controller
{
    /**
     * GET: Listar pacientes
     */
    public function index()
    {
        $paciente = Pacientes::all();
        return response()->json($paciente);
    }

    /**
     * POST: Crear paciente
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|max:20|unique:pacientes,documento',
            'edad' => 'required|integer|min:0|max:120',
            'fecha_nacimiento' => 'required|date',
            'email' => 'required|email|unique:pacientes,email',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string|max:255',
            'eps' => 'required|string|max:150',
            'tipo_sangre' => 'required|string|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $paciente = Pacientes::create($validator->validated());
        return response()->json($paciente, 201);
    }

    /**
     * GET: Mostrar un paciente
     */
    public function show($id)
    {
        $paciente = Pacientes::find($id);

        if (!$paciente) {
            return response()->json(['mensaje' => 'Paciente no encontrado'], 404);
        }

        return response()->json($paciente);
    }

    /**
     * PUT/PATCH: Actualizar paciente
     */
    public function update(Request $request, $id)
    {
        $paciente = Pacientes::find($id);

        if (!$paciente) {
            return response()->json(['mensaje' => 'Paciente no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'apellido' => 'sometimes|string|max:100',
            'documento' => 'sometimes|string|max:20|unique:pacientes,documento,' . $paciente->id,
            'edad' => 'sometimes|integer|min:0|max:120',
            'fecha_nacimiento' => 'sometimes|date',
            'email' => 'sometimes|email|unique:pacientes,email,' . $paciente->id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'sometimes|string|max:255',
            'eps' => 'sometimes|string|max:150',
            'tipo_sangre' => 'sometimes|string|max:5',
        ]);

        $paciente->update($validated);

        return response()->json($paciente, 200);
    }

    /**
     * DELETE: Eliminar paciente
     */
    public function destroy($id)
    {
        $paciente = Pacientes::find($id);

        if (!$paciente) {
            return response()->json(['mensaje' => 'Paciente no encontrado'], 404);
        }

        $paciente->delete();

        return response()->json(['message' => 'Paciente eliminado correctamente'], 200);
    }
}
 