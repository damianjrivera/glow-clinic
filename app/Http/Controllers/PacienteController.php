<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PacienteController extends Controller
{

    // LISTAR PACIENTES
    public function index(Request $request)
{

    $buscar = $request->buscar;

    $pacientes = Paciente::with('user')

        ->when($buscar, function ($query, $buscar) {

            $query->whereHas('user', function ($q) use ($buscar) {

                $q->where('name', 'like', "%$buscar%")
                  ->orWhere('email', 'like', "%$buscar%");

            });

        })

        ->get();

    return view('admin.pacientes.index', compact('pacientes','buscar'));

}


    // FORMULARIO CREAR PACIENTE
    public function create()
    {
        return view('admin.pacientes.create');
    }


    // GUARDAR PACIENTE
    public function store(Request $request)
{

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    // Crear usuario
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'paciente'
    ]);

    // Actualizar datos del paciente (ya fue creado automáticamente)
    $user->paciente->update([
        'telefono' => $request->telefono,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'sexo' => $request->sexo,
        'direccion' => $request->direccion
    ]);

    return redirect()->route('pacientes.index')
        ->with('success', 'Paciente creado correctamente');

}


    // FORMULARIO EDITAR
public function edit($id)
{
    $paciente = Paciente::with('user')->findOrFail($id);

    return view('admin.pacientes.edit', compact('paciente'));
}


    // ACTUALIZAR PACIENTE
    public function update(Request $request, $id)
{

    $paciente = Paciente::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
    ]);

    // actualizar usuario
    $paciente->user->update([
        'name' => $request->name,
        'email' => $request->email
    ]);

    // actualizar paciente
    $paciente->update([
        'telefono' => $request->telefono,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'sexo' => $request->sexo,
        'direccion' => $request->direccion
    ]);

    return redirect()->route('pacientes.index')
        ->with('success','Paciente actualizado correctamente');

}


    // ELIMINAR PACIENTE
    public function destroy($id)
    {

        $paciente = Paciente::findOrFail($id);

        $paciente->user()->delete(); 
        $paciente->delete();

        return redirect()->route('pacientes.index')
            ->with('success','Paciente eliminado');
    }

}