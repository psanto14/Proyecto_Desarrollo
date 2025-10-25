@extends('layouts.app') {{-- Hereda la estructura base del layout principal --}}
@section('content')

{{-- 🎨 Estilos internos (CSS embebido para diseño moderno y responsivo) --}}
<style>
    /* Sección principal tipo "Hero" (encabezado con fondo gradiente y texto centrado) */
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 100px 20px;
        text-align: center;
    }
    .hero h1 { font-size: 52px; font-weight: bold; margin-bottom: 20px; }
    .hero p { font-size: 20px; margin-bottom: 40px; }

    /* Botón principal (blanco con texto morado) */
    .btn-primary {
        background: white;
        color: #667eea;
        padding: 16px 40px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        margin: 10px;
        transition: all 0.3s;
    }
    .btn-primary:hover { transform: translateY(-3px); }

    /* Título de sección */
    .section-title {
        font-size: 36px;
        font-weight: bold;
        color: #2d3748;
        text-align: center;
        margin: 50px 0 15px 0;
    }

    /* Contenedor en cuadrícula para los productos destacados */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 60px 20px;
    }

    /* Tarjeta de producto */
    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    /* Imagen de producto o icono alternativo 💎 */
    .product-img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
    }

    /* Cuerpo del producto (nombre, descripción, precio, botón) */
    .product-body { padding: 20px; }
    .product-title { font-size: 18px; font-weight: bold; color: #2d3748; margin-bottom: 8px; }
    .product-desc { font-size: 14px; color: #718096; margin-bottom: 15px; }
    .product-price { font-size: 26px; font-weight: bold; color: #16a34a; margin-bottom: 12px; }

    /* Botón para ver detalles */
    .btn-view {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
        transition: all 0.3s;
        text-decoration: none;
        text-align: center;
        display: block;
    }
    .btn-view:hover { transform: scale(1.02); }
</style>

{{-- 🏠 Sección HERO (Encabezado de bienvenida) --}}
<div class="hero">
    <h1>💎 Bienvenido a Joyería J&J</h1>
    <p>Descubre nuestras exquisitas colecciones de joyas elegantes</p>
    <a href="/products" class="btn-primary">Explorar Productos</a>
</div>

{{-- ✨ Sección de productos destacados --}}
<h2 class="section-title">✨ Productos Destacados</h2>

{{-- Contenedor de productos en cuadrícula --}}
<div class="products-grid">
    {{-- Si existen productos --}}
    @if($products && count($products) > 0)
        {{-- Iterar sobre cada producto --}}
        @foreach($products as $product)
        <div class="product-card">
            {{-- Mostrar imagen del producto o un ícono si no tiene --}}
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
            @else
                <div class="product-img">💎</div>
            @endif

            {{-- Información del producto --}}
            <div class="product-body">
                <h3 class="product-title">{{ $product->name }}</h3>
                <p class="product-desc">{{ Str::limit($product->description, 70) }}</p>
                <div class="product-price">Q{{ number_format($product->price, 2) }}</div>
                {{-- Botón para ver detalles individuales --}}
                <a href="{{ route('products.show', $product) }}" class="btn-view">Ver Detalles →</a>
            </div>
        </div>
        @endforeach
    @else
        {{-- Mensaje si no hay productos en la BD --}}
        <p style="text-align: center; color: #718096; padding: 40px;">No hay productos</p>
    @endif
</div>

@endsection
