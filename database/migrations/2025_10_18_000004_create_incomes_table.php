<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');  // Proveedor
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');  // Usuario que registra
            $table->date('date');  // Fecha del ingreso
            $table->decimal('total', 8, 2);  // Total del ingreso
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
