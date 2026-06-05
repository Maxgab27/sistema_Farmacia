<?php
namespace App\Http\Controllers;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller {
    public function index() { $pacientes = Paciente::all(); return view('pacientes.index', compact('pacientes')); }
    public function create() { return view('pacientes.create'); }
   public function store(Request $request) {
    // 1. Validamos y capturamos los datos
    $datos = $request->validate([
        'nombre' => 'required',
        'apellido' => 'required',
        'fecha_nacimiento' => 'required',
        'genero' => 'required',
        'telefono' => 'required',
        'direccion' => 'required',
        'tipo_sangre' => 'required',
    ]);

    // 2. Intentamos guardar
    try {
        Paciente::create($datos);
        return redirect()->route('pacientes.index')->with('success', 'Guardado correctamente');
    } catch (\Exception $e) {
        // Si hay error, lo mostramos en pantalla
        dd($e->getMessage());
    }
}
    public function show(Paciente $paciente) { return view('pacientes.show', compact('paciente')); }
    public function edit(Paciente $paciente) { return view('pacientes.edit', compact('paciente')); }
    public function update(Request $request, Paciente $paciente) {
        $paciente->update($request->validate(['nombre' => 'required', 'apellido' => 'required', 'fecha_nacimiento' => 'required', 'genero' => 'required', 'telefono' => 'required', 'direccion' => 'required', 'tipo_sangre' => 'required']));
        return redirect()->route('pacientes.index');
    }
    public function destroy(Paciente $paciente) { $paciente->delete(); return redirect()->route('pacientes.index'); }
}