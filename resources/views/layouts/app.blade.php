<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clínica - Panel</title>

    <style>
        body{
            margin:0;
            font-family: Arial;
            display:flex;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#2c3e50;
            color:white;
            padding:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            margin:10px 0;
        }

        .sidebar a:hover{
            background:#34495e;
            padding:5px;
        }

        .content{
            flex:1;
            padding:20px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        button{
            padding:8px 15px;
            cursor:pointer;
        }
    </style>

</head>

<body>

<div class="sidebar">

    <h2>Clínica</h2>

    <a href="/admin">Dashboard</a>
    <a href="/pacientes">Pacientes</a>
    <a href="/citas">Citas</a>
    <a href="#">Historial</a>

</div>


<div class="content">

    <div class="topbar">

        <h2>@yield('title')</h2>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>

    </div>

    <hr>

    @yield('content')

</div>

</body>
</html>