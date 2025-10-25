<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Nombre del producto (ej: "Collar de plata")
            $table->text('description')->nullable();  // Descripción detallada
            $table->decimal('price', 8, 2);  // Precio (ej: 25.99)
            $table->integer('stock')->default(0);  // Stock disponible
            $table->string('image')->nullable();  // Ruta a la imagen del producto
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');  // Relación con categorías
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

