<?php
namespace App\Http\Controllers;
use App\Models\Diagnostico;
use Illuminate\Http\Request;

class DiagnosticoController extends Controller {
    public function index() { $diagnosticos = Diagnostico::all(); return view('diagnosticos.index', compact('diagnosticos')); }
    public function create() { return view('diagnosticos.create'); }
    public function store(Request $request) {
        Diagnostico::create($request->validate(['descripcion' => 'required', 'fecha' => 'required', 'paciente_id' => 'required', 'medico_id' => 'required', 'gravedad' => 'required', 'recomendaciones' => 'required', 'tipo_diagnostico' => 'required']));
        return redirect()->route('diagnosticos.index');
    }
    public function show(Diagnostico $diagnostico) { return view('diagnosticos.show', compact('diagnostico')); }
    public function edit(Diagnostico $diagnostico) { return view('diagnosticos.edit', compact('diagnostico')); }
    public function update(Request $request, Diagnostico $diagnostico) {
        $diagnostico->update($request->validate(['descripcion' => 'required', 'fecha' => 'required', 'paciente_id' => 'required', 'medico_id' => 'required', 'gravedad' => 'required', 'recomendaciones' => 'required', 'tipo_diagnostico' => 'required']));
        return redirect()->route('diagnosticos.index');
    }
    public function destroy(Diagnostico $diagnostico) { $diagnostico->delete(); return redirect()->route('diagnosticos.index'); }
}