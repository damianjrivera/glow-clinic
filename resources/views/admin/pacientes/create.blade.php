@extends('layouts.app')

@section('content')

<h2>Nuevo Paciente</h2>

<form action="{{ route('pacientes.store') }}" method="POST">

@csrf

<div>
<label>Nombre</label>
<input type="text" name="name" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" required>
</div>

<div>
<label>Contraseña</label>
<input type="password" name="password" required>
</div>

<div>
<label>Teléfono</label>
<input type="text" name="telefono">
</div>

<div>
<label>Fecha de nacimiento</label>
<input type="date" name="fecha_nacimiento">
</div>

<div>
<label>Sexo</label>
<select name="sexo">
<option value="">Seleccionar</option>
<option value="masculino">Masculino</option>
<option value="femenino">Femenino</option>
<option value="otro">Otro</option>
</select>
</div>

<div>
<label>Dirección</label>
<input type="text" name="direccion">
</div>

<br>

<button type="submit">Crear Paciente</button>

</form>

@endsection