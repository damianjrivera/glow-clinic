@extends('layouts.app')

@section('title','Pacientes')

@section('content')

<a href="{{ route('pacientes.create') }}">Nuevo Paciente</a>

<form method="GET" action="{{ route('pacientes.index') }}">

<input type="text" name="buscar" placeholder="Buscar paciente..." value="{{ $buscar }}">

<button type="submit">Buscar</button>

<a href="{{ route('pacientes.index') }}">Limpiar</a>

</form>

<br>

<table border="1" cellpadding="10">

<tr>
<th>Nombre</th>
<th>Email</th>
<th>Teléfono</th>
<th>Acciones</th>
</tr>

@foreach($pacientes as $paciente)

<tr>

<td>{{ $paciente->user->name ?? 'Sin usuario' }}</td>
<td>{{ $paciente->user->email ?? 'Sin correo' }}</td>
<td>{{ $paciente->telefono }}</td>

<td>

<a href="{{ route('pacientes.edit',$paciente->id) }}">Editar</a>

<form action="{{ route('pacientes.destroy',$paciente->id) }}" method="POST" style="display:inline;">

@csrf
@method('DELETE')

<button type="submit">Eliminar</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection