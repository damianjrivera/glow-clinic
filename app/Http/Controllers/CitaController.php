<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Cita;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with('paciente.user')->get();

        return view('admin.citas.index', compact('citas'));
    }

    public function create()
    {
        $pacientes = Paciente::with('user')->get();

        return view('admin.citas.create', compact('pacientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha'       => 'required|date',
            'hora'        => 'required',
            'motivo'      => 'required|string|max:255',
        ]);

        Cita::create([
            'paciente_id' => $request->paciente_id,
            'fecha'       => $request->fecha,
            'hora'        => $request->hora,
            'motivo'      => $request->motivo,
        ]);

        return redirect()->route('citas.index');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}