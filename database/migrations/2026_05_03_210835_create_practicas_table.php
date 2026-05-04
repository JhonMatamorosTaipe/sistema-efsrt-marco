<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('practicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained()->onDelete('cascade');
            $table->foreignId('empresa_id')->constrained()->onDelete('cascade');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('horas_realizadas')->default(0);
            $table->decimal('nota_final', 4, 2)->nullable();
            $table->enum('condicion', ['pendiente', 'en_proceso', 'culminada', 'desaprobada'])->default('pendiente');
            $table->string('supervisor')->nullable();
            $table->string('cargo_supervisor')->nullable();
            $table->boolean('estado')->default(true);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practicas');
    }
};