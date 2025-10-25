
@extends('layouts.app')
@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 30px 20px;">
    <h1 style="font-size: 28px; font-weight: bold; color: #2d3748; margin-bottom: 30px;">✏️ Editar Producto</h1>

    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Nombre del Producto *</label>
                <input type="text" name="name" value="{{ $product->name }}" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Descripción</label>
                <textarea name="description" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; resize: vertical; min-height: 100px;">{{ $product->description }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Precio (Q) *</label>
                    <input type="number" name="price" step="0.01" value="{{ $product->price }}" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;" required>
                </div>
                <div>
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Stock *</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;" required>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Categoría *</label>
                <select name="category_id" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @if($cat->id == $product->category_id) selected @endif>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                @if($product->image)
                    <div style="margin-bottom: 15px;">
                        <p style="font-weight: bold; color: #2d3748; margin-bottom: 10px;">Imagen Actual:</p>
                        <img src="{{ asset('storage/' . $product->image) }}" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    </div>
                @endif
                <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Cambiar Imagen</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                <p style="font-size: 12px; color: #718096; margin-top: 5px;">Deja en blanco si no deseas cambiarla</p>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 1; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer;">
                    ✓ Actualizar
                </button>
                <a href="{{ route('products.index') }}" style="flex: 1; background: #e2e8f0; color: #2d3748; padding: 14px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; text-align: center; text-decoration: none;">
                    ✕ Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
