@extends('layouts.app')

@section('content')

<h2>Lista de Citas</h2>

<a href="{{ route('citas.create') }}">Nueva Cita</a>

<table border="1" cellpadding="10">

<tr>
<th>Paciente</th>
<th>Fecha</th>
<th>Hora</th>
<th>Motivo</th>
<th>Estado</th>
</tr>

@foreach($citas as $cita)

<tr>

<td>{{ $cita->paciente->user->name }}</td>

<td>{{ $cita->fecha }}</td>

<td>{{ $cita->hora }}</td>

<td>{{ $cita->motivo }}</td>

<td>{{ $cita->estado }}</td>

</tr>

@endforeach

</table>

@endsection