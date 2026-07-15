<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
            $table->string('manzana', 10);
            $table->integer('numero');
            $table->decimal('metraje', 10, 2)->default(0);
            $table->decimal('precio_inicial', 10, 2)->default(0);
            $table->enum('estado', ['Libre','Reservado','Financiamiento','Vendido'])->default('Libre');
            $table->timestamps();
            $table->unique(['proyecto_id', 'manzana', 'numero']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
