<?php

namespace App\Http\Controllers;

use App\Models\Tratamiento;
use Illuminate\Http\Request;

class TratamientoController extends Controller
{
    public function index()
    {
        $tratamientos = Tratamiento::all();
        return view('tratamientos.index', compact('tratamientos'));
    }

    public function create()
    {
        return view('tratamientos.create');
    }

    public function store(Request $request)
    {
        // Validación completa
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'duracion' => 'required|string|max:255',
            'diagnostico_id' => 'required|integer',
            'medico_id' => 'required|integer',
            'estado' => 'required|string|max:255',
            'frecuencia_administracion' => 'required|string|max:255',
        ]);

        Tratamiento::create($validated);

        return redirect()->route('tratamientos.index')->with('success', 'Tratamiento creado exitosamente.');
    }

    public function show($id)
    {
        $tratamiento = Tratamiento::findOrFail($id);
        return view('tratamientos.show', compact('tratamiento'));
    }

    public function edit($id)
    {
        $tratamiento = Tratamiento::findOrFail($id);
        return view('tratamientos.edit', compact('tratamiento'));
    }

    public function update(Request $request, $id)
    {
        $tratamiento = Tratamiento::findOrFail($id);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'duracion' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'frecuencia_administracion' => 'required|string|max:255',
        ]);

        $tratamiento->update($validated);
        
        return redirect()->route('tratamientos.index')->with('success', 'Tratamiento actualizado correctamente.');
    }
}