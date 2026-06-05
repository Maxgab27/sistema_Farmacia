<?php
namespace App\Http\Controllers;
use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller {
    public function index() { $medicos = Medico::all(); return view('medicos.index', compact('medicos')); }
    public function create() { return view('medicos.create'); }
    public function store(Request $request) {
        Medico::create($request->validate(['nombre' => 'required', 'apellido' => 'required', 'especialidad' => 'required', 'telefono' => 'required', 'email' => 'required', 'licencia' => 'required', 'anos_experiencia' => 'required']));
        return redirect()->route('medicos.index');
    }
    public function show(Medico $medico) { return view('medicos.show', compact('medico')); }
    public function edit(Medico $medico) { return view('medicos.edit', compact('medico')); }
    public function update(Request $request, Medico $medico) {
        $medico->update($request->validate(['nombre' => 'required', 'apellido' => 'required', 'especialidad' => 'required', 'telefono' => 'required', 'email' => 'required', 'licencia' => 'required', 'anos_experiencia' => 'required']));
        return redirect()->route('medicos.index');
    }
    public function destroy(Medico $medico) { $medico->delete(); return redirect()->route('medicos.index'); }
}