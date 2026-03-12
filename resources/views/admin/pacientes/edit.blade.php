@extends('layouts.app')

@section('content')

<h2>Editar Paciente</h2>

<form action="{{ route('pacientes.update',$paciente->id) }}" method="POST">

@csrf
@method('PUT')

<div>
<label>Nombre</label>
<input type="text" name="name" value="{{ $paciente->user->name }}" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" value="{{ $paciente->user->email }}" required>
</div>

<div>
<label>Teléfono</label>
<input type="text" name="telefono" value="{{ $paciente->telefono }}">
</div>

<div>
<label>Fecha de nacimiento</label>
<input type="date" name="fecha_nacimiento" value="{{ $paciente->fecha_nacimiento }}">
</div>

<div>
<label>Sexo</label>

<select name="sexo">

<option value="masculino" {{ $paciente->sexo == 'masculino' ? 'selected' : '' }}>Masculino</option>

<option value="femenino" {{ $paciente->sexo == 'femenino' ? 'selected' : '' }}>Femenino</option>

<option value="otro" {{ $paciente->sexo == 'otro' ? 'selected' : '' }}>Otro</option>

</select>

</div>

<div>
<label>Dirección</label>
<input type="text" name="direccion" value="{{ $paciente->direccion }}">
</div>

<br>

<button type="submit">Actualizar Paciente</button>

</form>

@endsection