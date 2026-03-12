@extends('layouts.app')

@section('content')

<h2>Nueva Cita</h2>

<form action="{{ route('citas.store') }}" method="POST">

@csrf

<div>
<label>Paciente</label>

<select name="paciente_id">

@foreach($pacientes as $paciente)

<option value="{{ $paciente->id }}">
{{ $paciente->user->name }}
</option>

@endforeach

</select>

</div>

<div>
<label>Fecha</label>
<input type="date" name="fecha">
</div>

<div>
<label>Hora</label>
<input type="time" name="hora">
</div>

<div>
<label>Motivo</label>
<textarea name="motivo"></textarea>
</div>

<button type="submit">Guardar cita</button>

</form>

@endsection