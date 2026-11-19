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

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, sans-serif; }
        body { background-color: var(--color-fondo); color: var(--color-texto); display: flex; flex-direction: column; min-height: 100vh; }
        header { background-color: var(--color-primario); color: var(--color-fondo); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        header a { color: var(--color-fondo); text-decoration: none; font-weight: 600; margin-left: 1rem; }
        header a:hover { color: var(--color-acento); }
        main { flex: 1; max-width: 1050px; width: 100%; margin: 2rem auto; padding: 0 1.5rem; }
        h1, h2 { color: var(--color-primario); margin-bottom: 1rem; }
        .card { border: 2px solid var(--color-secundario); padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { background-color: var(--color-secundario); color: var(--color-fondo); text-align: left; padding: 0.75rem; }
        td { padding: 0.75rem; border-bottom: 1px solid var(--color-secundario); }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-secundario); }
        input, select, textarea { width: 100%; padding: 0.6rem; border: 1px solid var(--color-secundario); border-radius: 4px; background-color: var(--color-fondo); color: var(--color-texto); }
        .btn { background-color: var(--color-acento); color: var(--color-texto); padding: 0.65rem 1.25rem; border: none; border-radius: 4px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-secundario { background-color: var(--color-secundario); color: var(--color-fondo); }
        .alert-error { border-left: 4px solid var(--color-primario); padding: 0.75rem; margin-bottom: 1rem; color: var(--color-primario); font-weight: 600; }
        .alert-success { border-left: 4px solid var(--color-secundario); padding: 0.75rem; margin-bottom: 1rem; color: var(--color-secundario); font-weight: 600; }
        footer { background-color: var(--color-secundario); color: var(--color-fondo); text-align: center; padding: 1rem; margin-top: auto; }
        .inline-form { display: inline; }
        .btn-logout { margin-left: 1rem; }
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
                    <a href="{{ route('artesano.dashboard') }}">Panel Artesano</a>
                    <a href="{{ route('artesano.productos') }}">Mis Productos</a>
                    <a href="{{ route('artesano.productos.crear') }}">Publicar Producto</a>
                @else
                    <a href="{{ route('comprador.dashboard') }}">Mis Pedidos</a>
                    <a href="{{ route('comprador.catalogo') }}">Catálogo Artesanal</a>
                    <a href="{{ route('comprador.pedidos.crear') }}">Registrar Pedido</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-logout">Cerrar Sesión ({{ auth()->user()->rol }})</button>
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
        <p>Marketplace de Productos Artesanales &copy; 2026 - Lenguaje de Programación III (UDH)</p>
    </footer>
</body>
</html>
