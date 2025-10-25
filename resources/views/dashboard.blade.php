@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
    <h1 style="font-size: 32px; font-weight: bold; color: #2d3748; margin-bottom: 30px;">
        ✓ Bienvenido, {{ auth()->user()->name }}!
    </h1>

    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 30px;">
        <p style="color: #718096; font-size: 16px; line-height: 1.6;">
            Estás en tu panel de control. Desde aquí puedes gestionar tu perfil y acceder a los productos.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <a href="/products" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 12px; text-decoration: none; text-align: center; font-weight: bold; font-size: 18px; transition: transform 0.3s;">
            📦 Ver Productos
        </a>

        @if(auth()->user()->hasRole('admin'))
            <a href="/products/create" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 30px; border-radius: 12px; text-decoration: none; text-align: center; font-weight: bold; font-size: 18px; transition: transform 0.3s;">
                ➕ Agregar Producto
            </a>
        @endif

        <a href="/profile" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 30px; border-radius: 12px; text-decoration: none; text-align: center; font-weight: bold; font-size: 18px; transition: transform 0.3s;">
            👤 Mi Perfil
        </a>
    </div>
</div>
@endsection
