<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    // Obtener todas las personas
    public function index()
    {
        $personas = Persona::all();
        
        return response()->json([
            'success' => true,
            'message' => 'Personas obtenidas correctamente',
            'data' => $personas
        ], 200);
    }

    // Obtener una persona específica
    public function show($id)
    {
        $persona = Persona::find($id);
        
        if (!$persona) {
            return response()->json([
                'success' => false,
                'message' => 'Persona no encontrada'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $persona
        ], 200);
    }
}

