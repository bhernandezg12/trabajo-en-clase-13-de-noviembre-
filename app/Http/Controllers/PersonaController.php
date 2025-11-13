<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    /**
     * Obtener todas las personas (solo nombre y estudios)
     */
    public function index()
    {
        $personas = Persona::select('id', 'nombre', 'estudios')->get();
        
        return response()->json($personas, 200);
    }

    /**
     * Obtener una persona específica por ID
     */
    public function show($id)
    {
        $persona = Persona::select('id', 'nombre', 'estudios')->find($id);
        
        if (!$persona) {
            return response()->json([
                'error' => 'Persona no encontrada'
            ], 404);
        }
        
        return response()->json($persona, 200);
    }
}
