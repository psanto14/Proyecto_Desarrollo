@extends('layouts.app')
@section('content')
<div style="max-width: 1000px; margin: 0 auto; padding: 40px 20px;">
    <a href="/products" style="color: #667eea; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px;">← Volver al Catálogo</a>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <!-- IMAGEN -->
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 12px;">
            @else
                <div style="width: 100%; height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 120px; border-radius: 12px;">💎</div>
            @endif
        </div>

        <!-- INFORMACIÓN -->
        <div>
            <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: bold; display: inline-block; margin-bottom: 20px;">{{ $product->category->name ?? 'Colección' }}</span>

            <h1 style="font-size: 36px; font-weight: bold; color: #2d3748; margin-bottom: 15px;">{{ $product->name }}</h1>

            <div style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-bottom: 25px;">
                <div style="font-size: 42px; font-weight: bold; color: #16a34a;">Q{{ number_format($product->price, 2) }}</div>
            </div>

            <div style="padding: 15px; border-radius: 8px; margin-bottom: 25px; @if($product->stock > 0) background: #dcfce7; color: #166534; @else background: #fee2e2; color: #991b1b; @endif font-weight: bold;">
                @if($product->stock > 0)
                    ✓ {{ $product->stock }} unidades disponibles
                @else
                    ✗ Producto Agotado
                @endif
            </div>

            <p style="color: #718096; font-size: 16px; line-height: 1.7; margin-bottom: 25px;">{{ $product->description ?: 'Producto de alta calidad de nuestra colección exclusiva.' }}</p>

            <div style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
                    <span style="color: #718096; font-weight: 600;">Categoría:</span>
                    <span style="color: #2d3748; font-weight: bold;">{{ $product->category->name ?? 'General' }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0;">
                    <span style="color: #718096; font-weight: 600;">Stock:</span>
                    <span style="color: #2d3748; font-weight: bold;">{{ $product->stock }} unidades</span>
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('products.edit', $product) }}" style="flex: 1; background: #e2e8f0; color: #2d3748; padding: 14px; border-radius: 8px; text-decoration: none; font-weight: bold; text-align: center;">✏️ Editar</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="flex: 1;">
                        @csrf @method('DELETE')
                        <button type="submit" style="width: 100%; background: #fee2e2; color: #991b1b; padding: 14px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
