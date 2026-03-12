@extends('layouts.app')

@section('title')
Dashboard Doctora
@endsection

@section('content')

<h3>Bienvenida {{ Auth::user()->name }}</h3>

<p>Este es el panel de administración de la clínica.</p>

<div style="display:flex; gap:20px; margin-top:20px;">

<div style="background:#3498db; color:white; padding:20px;">
<h3>Pacientes</h3>
<p>0 registrados</p>
</div>

<div style="background:#2ecc71; color:white; padding:20px;">
<h3>Citas hoy</h3>
<p>0 citas</p>
</div>

<div style="background:#e67e22; color:white; padding:20px;">
<h3>Formularios</h3>
<p>0 pendientes</p>
</div>

</div>

@endsection