<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::all();
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('medicamentos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'dosis' => 'required|string',
            'frecuencia' => 'required|string',
            'duracion' => 'required|string',
            'tratamiento_id' => 'required',
            'proveedor' => 'required|string',
            'efectos_secundarios' => 'nullable|string',
        ]);

        Medicamento::create($validated);
        return redirect()->route('medicamentos.index')->with('success', 'Medicamento registrado.');
    }

    public function show($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.show', compact('medicamento'));
    }

    public function edit($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        $medicamento->update($request->all());
        return redirect()->route('medicamentos.index')->with('success', 'Actualizado.');
    }
}