<?php

namespace App\Http\Controllers;

use App\Models\Medicos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicosController extends Controller
{
    /**
     * GET: Listar médicos
     */
    public function index()
    {
        $medico = Medicos::all();
        return response()->json($medico);
    }

    /**
     * POST: Crear médico
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|max:20|unique:medicos,documento',
            'especialidad' => 'required|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'email' => 'required|email|unique:medicos,email',
            'consultorio' => 'required|string|max:100',
            'ciudad' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $medico = Medicos::create($validator->validated());
        return response()->json($medico, 201);
    }

    /**
     * GET: Mostrar un médico
     */
    public function show($id)
    {
        $medico = Medicos::find($id);

        if (!$medico) {
            return response()->json(['mensaje' => 'Médico no encontrado'], 404);
        }

        return response()->json($medico);
    }

    /**
     * PUT/PATCH: Actualizar médico
     */
    public function update(Request $request, $id)
    {
        $medico = Medicos::find($id);

        if (!$medico) {
            return response()->json(['mensaje' => 'Médico no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'apellido' => 'sometimes|string|max:100',
            'documento' => 'sometimes|string|max:20|unique:medicos,documento,' . $medico->id,
            'especialidad' => 'sometimes|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'email' => 'sometimes|email|unique:medicos,email,' . $medico->id,
            'consultorio' => 'sometimes|string|max:100',
            'ciudad' => 'sometimes|string|max:100',
        ]);

        $medico->update($validated);

        return response()->json($medico, 200);
    }

    /**
     * DELETE: Eliminar médico
     */
    public function destroy($id)
    {
        $medico = Medicos::find($id);

        if (!$medico) {
            return response()->json(['mensaje' => 'Médico no encontrado'], 404);
        }

        $medico->delete();

        return response()->json(['message' => 'Médico eliminado correctamente'], 200);
    }
}
