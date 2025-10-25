<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '💎 Joyas Premium') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; margin: 0; padding: 0;">

    <nav style="background: linear-gradient(135deg, #3756dd 0%, #272424 100%); color: white; padding: 1rem 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">

            <!-- LOGO -->
            <a href="/" style="color: white; text-decoration: none; font-size: 22px; font-weight: bold;">💎 Joyas Premium</a>

            <!-- MENÚ -->
           <div style="display: flex; gap: 25px; align-items: center; flex-wrap: wrap;">
    <a href="/" style="color: white; text-decoration: none; font-weight: bold; background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 5px; transition: opacity 0.3s;">Inicio</a>
    <a href="/products" style="color: white; text-decoration: none; font-weight: bold; background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 5px; transition: opacity 0.3s;">📦 Productos</a>
    <a href="/contact" style="color: white; text-decoration: none; font-weight: bold; background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 5px; transition: opacity 0.3s;">📧 Contacto</a>


                @auth
                    <!-- DASHBOARD LINK -->
                    <a href="/dashboard" style="color: white; text-decoration: none; font-weight: bold; background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 5px; transition: opacity 0.3s;">📊 Dashboard</a>

                    <!-- MI NOMBRE - CLICKEABLE AL DASHBOARD -->
                    <a href="/dashboard" style="color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 5px; font-weight: bold; transition: opacity 0.3s;">
                        👤 {{ auth()->user()->name }}
                    </a>

                    <!-- BOTÓN SALIR -->
                    <form action="/logout" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: rgba(255,255,255,0.2); border: 1px solid white; color: white; padding: 8px 16px; border-radius: 5px; cursor: pointer; transition: opacity 0.3s;">Salir</button>
                    </form>
                @else
                    <a href="/login" style="color: white; text-decoration: none; transition: opacity 0.3s;">Login</a>
                    <a href="/register" style="background: rgba(255,255,255,0.3); color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; transition: opacity 0.3s;">Registro</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer style="background: #2d3748; color: white; padding: 30px 20px; text-align: center; margin-top: 50px;">
        <p>© 2025 Joyas Premium. Todos los derechos reservados.</p>
        <p style="font-size: 12px; margin-top: 10px; opacity: 0.8;">Guatemala, Quetzaltenango</p>
    </footer>

</body>
</html>
