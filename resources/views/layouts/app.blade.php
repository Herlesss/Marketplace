<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumaq Maki - Marketplace Artesanal</title>
    <style>
        :root {
            --color-primario: #9C3D26;
            --color-secundario: #2B4C3F;
            --color-acento: #D98A2B;
            --color-fondo: #FAF6F0;
            --color-texto: #231F20;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background-color: var(--color-fondo); color: var(--color-texto); display: flex; flex-direction: column; min-height: 100vh; }
        header { background-color: var(--color-primario); color: var(--color-fondo); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; }
        header a { color: var(--color-fondo); text-decoration: none; font-weight: 600; margin-left: 1rem; }
        header a:hover { color: var(--color-acento); }
        main { flex: 1; max-width: 1100px; width: 100%; margin: 2rem auto; padding: 0 1.5rem; }
        h1, h2 { color: var(--color-primario); margin-bottom: 1rem; }
        .card { border: 2px solid var(--color-secundario); padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; background-color: var(--color-fondo); }
        .grid-kpi { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .kpi-box { border: 2px solid var(--color-primario); border-radius: 8px; padding: 1rem; text-align: center; }
        .kpi-num { font-size: 1.6rem; font-weight: 800; color: var(--color-secundario); margin-top: 0.35rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { background-color: var(--color-secundario); color: var(--color-fondo); text-align: left; padding: 0.75rem; }
        td { padding: 0.75rem; border-bottom: 1px solid var(--color-secundario); vertical-align: middle; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-secundario); }
        input, select, textarea { width: 100%; padding: 0.6rem; border: 1px solid var(--color-secundario); border-radius: 4px; background-color: var(--color-fondo); color: var(--color-texto); }
        .btn { background-color: var(--color-acento); color: var(--color-texto); padding: 0.6rem 1.15rem; border: none; border-radius: 4px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; font-size: 0.92rem; }
        .btn-secundario { background-color: var(--color-secundario); color: var(--color-fondo); }
        .btn-peligro { background-color: var(--color-primario); color: var(--color-fondo); }
        .btn-sm { padding: 0.35rem 0.65rem; font-size: 0.85rem; }
        .alert-error { border-left: 4px solid var(--color-primario); padding: 0.65rem; margin-top: 0.35rem; color: var(--color-primario); font-weight: 600; }
        .alert-success { border-left: 4px solid var(--color-secundario); padding: 0.8rem; margin-bottom: 1rem; color: var(--color-secundario); font-weight: 700; }
        footer { background-color: var(--color-secundario); color: var(--color-fondo); text-align: center; padding: 1rem; margin-top: auto; }
        .inline-form { display: inline; }
        .btn-logout { margin-left: 1rem; }
        @media print { header, footer, .no-print { display: none; } }
    </style>
</head>
<body>
    <header>
        <div>
            <strong>Sumaq Maki | Marketplace de Productos Artesanales</strong>
        </div>
        <nav>
            <a href="{{ route('welcome') }}">Inicio</a>

            @guest
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest

            @auth
                @if(auth()->user()->rol === 'artesano')
                    <a href="{{ route('artesano.dashboard') }}">Panel y Pedidos</a>
                    <a href="{{ route('artesano.productos') }}">Mis Productos</a>
                    <a href="{{ route('artesano.productos.crear') }}">Publicar</a>
                    <a href="{{ route('artesano.metricas') }}">Métricas</a>
                @else
                    <a href="{{ route('comprador.dashboard') }}">Mis Pedidos</a>
                    <a href="{{ route('comprador.catalogo') }}">Catálogo</a>
                    <a href="{{ route('comprador.valoraciones') }}">Valoraciones</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-logout">Salir ({{ auth()->user()->rol }})</button>
                </form>
            @endauth
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>Sumaq Maki - Marketplace de Productos Artesanales v1.0 &copy; 2026 - Lenguaje de Programación III (UDH)</p>
    </footer>
</body>
</html>
