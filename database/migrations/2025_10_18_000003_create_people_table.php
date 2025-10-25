<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Nombre del cliente o proveedor
            $table->enum('type', ['cliente', 'proveedor']);  // Tipo: cliente o proveedor
            $table->string('email')->unique()->nullable();  // Email (opcional)
            $table->string('phone')->nullable();  // Teléfono
            $table->string('address')->nullable();  // Dirección
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
