<?php

namespace App\Http\Controllers;

use App\Models\Especialidades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EspecialidadesController extends Controller
{
    public function index()
    {
         $especialidad = Especialidades::all();
        return response()->json($especialidad);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_paciente' => 'required|string|max:100',
            'descripcion_paciente' => 'nullable|string',
        ]);

       
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $especialidad = Especialidades::create($validator->validated());
        return response()->json($especialidad, 201);
    }

    public function show ($id)
    {
          $especialidad = Especialidades::find($id);
        
        if (!$especialidad) {
            return response()->json(['mensaje' => 'especialidad no se encuentra'], 404);
        }

        return response()->json($especialidad);
    }

    public function update(Request $request, $id)
    {
        $especialidad = Especialidades::find($id);

        
        if (!$especialidad) {
            return response()->json(['mensaje' => 'especialidad no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre_paciente' => 'sometimes|string|max:100',
            'descripcion_paciente' => 'nullable|string',
        ]);

        $especialidad->update($validated);

        return response()->json($especialidad, 200);
    }

     public function destroy($id)
    {
        $especialidad = Especialidades::find($id);

        if (!$especialidad) {
            return response()->json(['mensaje' => 'especialidad no encontrado'], 404);
        }

        $especialidad->delete();

        return response()->json(['message' => 'especialidad eliminado correctamente'], 200);
    }
}
