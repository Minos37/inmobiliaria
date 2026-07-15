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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('asesor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('dni', 20);
            $table->string('telefono', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->enum('estado', ['financiamiento','reservado','contado','desistido'])->default('reservado');
            $table->decimal('precio_lote', 10, 2)->default(0);
            $table->decimal('cuota_mensual', 10, 2)->default(0);
            $table->integer('numero_cuotas')->default(0);
            $table->decimal('total_pagado', 10, 2)->default(0);
            $table->decimal('precio_restante', 10, 2)->default(0);
            $table->date('fecha_registro');
            $table->date('fecha_limite_pago')->nullable();
            $table->string('co_titular_nombres', 100)->nullable();
            $table->string('co_titular_apellidos', 100)->nullable();
            $table->string('co_titular_dni', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
