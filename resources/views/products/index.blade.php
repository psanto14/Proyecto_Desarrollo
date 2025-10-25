@extends('layouts.app')
@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 30px 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: bold; color: #2d3748;">📦 Catálogo de Productos</h1>
        @if(auth()->user() && auth()->user()->hasRole('admin'))
            <a href="{{ route('products.create') }}" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                ➕ Nuevo Producto
            </a>
        @endif
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; border-left: 4px solid #38a169; color: #22543d; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 16px; text-align: left; font-weight: bold; color: #2d3748;">Producto</th>
                        <th style="padding: 16px; text-align: left; font-weight: bold; color: #2d3748;">Categoría</th>
                        <th style="padding: 16px; text-align: right; font-weight: bold; color: #2d3748;">Precio</th>
                        <th style="padding: 16px; text-align: center; font-weight: bold; color: #2d3748;">Stock</th>
                        <th style="padding: 16px; text-align: center; font-weight: bold; color: #2d3748;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 16px; color: #2d3748; font-weight: 500;">{{ $product->name }}</td>
                        <td style="padding: 16px; color: #718096;">{{ $product->category->name ?? 'Sin categoría' }}</td>
                        <td style="padding: 16px; text-align: right; color: #16a34a; font-weight: bold;">Q{{ number_format($product->price, 2) }}</td>
                        <td style="padding: 16px; text-align: center;">
                            @if($product->stock > 0)
                                <span style="background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 20px; font-size: 12px;">{{ $product->stock }}</span>
                            @else
                                <span style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 20px; font-size: 12px;">Agotado</span>
                            @endif
                        </td>
                        <td style="padding: 16px; text-align: center;">
                            <a href="{{ route('products.show', $product) }}" style="background: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 12px; margin: 0 2px; display: inline-block;">👁️ Ver</a>
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('products.edit', $product) }}" style="background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 12px; margin: 0 2px; display: inline-block;">✏️ Editar</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #991b1b; padding: 6px 12px; border: none; border-radius: 5px; font-size: 12px; margin: 0 2px; cursor: pointer;" onclick="return confirm('¿Eliminar?');">🗑️ Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div style="margin-top: 20px;">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
