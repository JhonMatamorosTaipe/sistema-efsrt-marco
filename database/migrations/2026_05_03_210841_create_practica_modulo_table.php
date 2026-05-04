<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('practica_modulo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practica_id')->constrained()->onDelete('cascade');
            $table->foreignId('modulo_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // Índice único para evitar duplicados
            $table->unique(['practica_id', 'modulo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practica_modulo');
    }
};