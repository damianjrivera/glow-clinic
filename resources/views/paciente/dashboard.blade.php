<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Paciente – Glow Clinic</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream:      #FAF6F1;
            --blush:      #E8C9BC;
            --rose:       #C9897A;
            --deep-rose:  #9E5A4E;
            --sage:       #A8B5A2;
            --warm-white: #FDF9F5;
            --text-dark:  #3A2E2A;
            --text-mid:   #7A6560;
            --sidebar-w:  300px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── OVERLAY ── */
        #overlay {
            position: fixed; inset: 0;
            background: rgba(58, 46, 42, 0.35);
            backdrop-filter: blur(3px);
            z-index: 90;
            opacity: 0;
            pointer-events: none;
            transition: opacity .35s ease;
        }
        #overlay.active { opacity: 1; pointer-events: all; }

        /* ── SIDEBAR ── */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100%;
            background: var(--warm-white);
            z-index: 100;
            transform: translateX(-100%);
            transition: transform .4s cubic-bezier(.77,0,.175,1);
            display: flex; flex-direction: column;
            border-right: 1px solid var(--blush);
            box-shadow: 4px 0 32px rgba(200,137,122,.15);
        }
        #sidebar.open { transform: translateX(0); }

        .sidebar-header {
            padding: 2.2rem 2rem 1.5rem;
            border-bottom: 1px solid var(--blush);
            display: flex; align-items: center; justify-content: space-between;
        }
        .sidebar-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem; font-weight: 500;
            color: var(--deep-rose);
            letter-spacing: .04em;
        }
        .sidebar-logo span { font-style: italic; color: var(--rose); }

        #close-btn {
            background: none; border: none; cursor: pointer;
            color: var(--text-mid); font-size: 1.4rem;
            line-height: 1; padding: 4px;
            transition: color .2s;
        }
        #close-btn:hover { color: var(--deep-rose); }

        /* user pill */
        .user-pill {
            margin: 1.5rem 1.5rem .5rem;
            background: linear-gradient(135deg, var(--blush) 0%, #f0d8cf 100%);
            border-radius: 50px;
            padding: .75rem 1.2rem;
            display: flex; align-items: center; gap: .75rem;
        }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--rose);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 500; font-size: .95rem;
            flex-shrink: 0;
        }
        .user-info small { display: block; font-size: .7rem; color: var(--text-mid); letter-spacing: .06em; text-transform: uppercase; }
        .user-info strong { font-size: .9rem; color: var(--text-dark); font-weight: 500; }

        /* nav */
        nav { flex: 1; padding: 1.2rem 1rem; overflow-y: auto; }
        .nav-label {
            font-size: .65rem; letter-spacing: .12em; text-transform: uppercase;
            color: var(--text-mid); padding: .6rem .6rem .3rem;
        }
        .nav-item {
            display: flex; align-items: center; gap: .85rem;
            padding: .75rem .9rem;
            border-radius: 10px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: .9rem; font-weight: 400;
            transition: background .2s, color .2s;
            cursor: pointer;
        }
        .nav-item:hover { background: rgba(232,201,188,.4); color: var(--deep-rose); }
        .nav-item .icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--cream);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
            transition: background .2s;
        }
        .nav-item:hover .icon { background: var(--blush); }

        .sidebar-footer {
            padding: 1.2rem 1rem 1.8rem;
            border-top: 1px solid var(--blush);
        }

        /* ── HAMBURGER ── */
        #menu-btn {
            position: fixed; top: 1.2rem; left: 1.2rem; z-index: 80;
            width: 46px; height: 46px; border-radius: 12px;
            background: var(--warm-white);
            border: 1px solid var(--blush);
            box-shadow: 0 2px 16px rgba(200,137,122,.18);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 5px; cursor: pointer;
            transition: background .2s, box-shadow .2s;
        }
        #menu-btn:hover { background: var(--blush); }
        #menu-btn span {
            display: block; width: 20px; height: 1.5px;
            background: var(--deep-rose);
            border-radius: 2px;
            transition: transform .35s, opacity .35s;
        }
        #menu-btn.active span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
        #menu-btn.active span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        #menu-btn.active span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }

        /* ── MAIN ── */
        main { padding: 1.5rem 2rem 3rem; max-width: 900px; margin: 0 auto; }

        /* ── WELCOME BANNER ── */
        .banner {
            margin-top: 5rem;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            min-height: 220px;
            display: flex; align-items: center;
            background: linear-gradient(135deg, #e8c9bc 0%, #d4a898 40%, #c9897a 100%);
            box-shadow: 0 8px 40px rgba(158,90,78,.2);
        }
        .banner-bg {
            position: absolute; inset: 0;
            background-image:
                radial-gradient(circle at 80% 20%, rgba(255,255,255,.25) 0%, transparent 50%),
                radial-gradient(circle at 10% 90%, rgba(255,255,255,.15) 0%, transparent 40%);
        }
        /* decorative petals */
        .petal {
            position: absolute;
            border-radius: 50% 0 50% 0;
            opacity: .18;
            background: #fff;
        }
        .petal-1 { width: 140px; height: 140px; top: -40px; right: 60px; transform: rotate(25deg); }
        .petal-2 { width: 90px;  height: 90px;  bottom: -20px; right: 140px; transform: rotate(60deg); }
        .petal-3 { width: 60px;  height: 60px;  top: 20px; right: 200px; transform: rotate(10deg); }

        .banner-content { position: relative; z-index: 1; padding: 2.5rem 3rem; }
        .banner-tag {
            font-size: .68rem; letter-spacing: .18em; text-transform: uppercase;
            color: rgba(255,255,255,.85);
            background: rgba(255,255,255,.2);
            padding: .3rem .8rem; border-radius: 20px; display: inline-block;
            margin-bottom: .8rem;
        }
        .banner-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 300; color: #fff;
            line-height: 1.15;
            margin-bottom: .5rem;
        }
        .banner-title em { font-style: italic; font-weight: 400; }
        .banner-sub { color: rgba(255,255,255,.85); font-size: .9rem; font-weight: 300; }

        /* ── CARDS ── */
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem; font-weight: 400;
            color: var(--text-dark);
            margin: 2.5rem 0 1rem;
            padding-left: .2rem;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.1rem;
        }
        .card {
            background: var(--warm-white);
            border: 1px solid var(--blush);
            border-radius: 16px;
            padding: 1.5rem 1.4rem;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            position: relative; overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--rose), var(--blush));
            opacity: 0; transition: opacity .2s;
        }
        .card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(200,137,122,.15); }
        .card:hover::before { opacity: 1; }
        .card-icon { font-size: 1.7rem; margin-bottom: .8rem; }
        .card-title { font-weight: 500; font-size: .95rem; margin-bottom: .3rem; }
        .card-desc { font-size: .8rem; color: var(--text-mid); line-height: 1.5; }

        /* logout */
        .logout-form button {
            width: 100%; padding: .75rem;
            border: 1px solid var(--blush);
            background: none; border-radius: 10px;
            color: var(--text-mid); font-family: 'Jost', sans-serif;
            font-size: .85rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            transition: background .2s, color .2s;
        }
        .logout-form button:hover { background: #fae8e3; color: var(--deep-rose); }
    </style>
</head>
<body>

<!-- Overlay -->
<div id="overlay"></div>

<!-- Botón hamburguesa -->
<button id="menu-btn" aria-label="Abrir menú">
    <span></span><span></span><span></span>
</button>

<!-- Sidebar -->
<aside id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">Glow <span>Clinic</span></div>
        <button id="close-btn" aria-label="Cerrar menú">✕</button>
    </div>

    <div class="user-pill">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="user-info">
            <small>Paciente</small>
            <strong>{{ auth()->user()->name }}</strong>
        </div>
    </div>

    <nav>
        <p class="nav-label">Mi espacio</p>
        <a class="nav-item" href="#">
            <span class="icon">📋</span> Responder formularios
        </a>
        <a class="nav-item" href="#">
            <span class="icon">🗂️</span> Historial médico
        </a>
        <a class="nav-item" href="#">
            <span class="icon">📅</span> Mis citas
        </a>

        <p class="nav-label" style="margin-top:.8rem">Cuenta</p>
        <a class="nav-item" href="#">
            <span class="icon">👤</span> Mi perfil
        </a>
        <a class="nav-item" href="#">
            <span class="icon">🔔</span> Notificaciones
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit">⟵ &nbsp;Cerrar sesión</button>
        </form>
    </div>
</aside>

<!-- Contenido principal -->
<main>

    <!-- Banner de bienvenida -->
    <div class="banner">
        <div class="banner-bg"></div>
        <div class="petal petal-1"></div>
        <div class="petal petal-2"></div>
        <div class="petal petal-3"></div>
        <div class="banner-content">
            <span class="banner-tag">✦ Panel del paciente</span>
            <h1 class="banner-title">
                Bienvenida de vuelta,<br><em>{{ auth()->user()->name }}</em>
            </h1>
            <p class="banner-sub">Tu piel merece el mejor cuidado. ¿En qué podemos ayudarte hoy?</p>
        </div>
    </div>

    <!-- Cards de acceso rápido -->
    <h2 class="section-title">Acceso rápido</h2>
    <div class="cards">
        <div class="card">
            <div class="card-icon">📋</div>
            <div class="card-title">Formularios</div>
            <div class="card-desc">Completa los cuestionarios de seguimiento que tu especialista preparó para ti.</div>
        </div>
        <div class="card">
            <div class="card-icon">🗂️</div>
            <div class="card-title">Historial médico</div>
            <div class="card-desc">Consulta tus diagnósticos, tratamientos y evolución de tu piel.</div>
        </div>
        <div class="card">
            <div class="card-icon">📅</div>
            <div class="card-title">Mis citas</div>
            <div class="card-desc">Revisa tus próximas citas o solicita una nueva con tu dermatóloga.</div>
        </div>
    </div>

</main>

<script>
    const menuBtn  = document.getElementById('menu-btn');
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('overlay');
    const closeBtn = document.getElementById('close-btn');

    function openMenu() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        menuBtn.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        menuBtn.classList.remove('active');
        document.body.style.overflow = '';
    }

    menuBtn.addEventListener('click', () =>
        sidebar.classList.contains('open') ? closeMenu() : openMenu()
    );
    closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
</script>

</body>
</html>