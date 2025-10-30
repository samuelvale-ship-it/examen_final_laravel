<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        return Empleado::all();
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'cargo' => 'required|string|max:255',
                'email' => 'required|email|unique:empleados,email',
            ]);

            $empleado = Empleado::create($validated);
            return response()->json($empleado, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al guardar empleado', 'detalle' => $e->getMessage()], 500);
        }
    }
}
