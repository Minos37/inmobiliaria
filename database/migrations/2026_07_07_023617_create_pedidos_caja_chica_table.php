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
        Schema::create('pedidos_caja_chica', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_solicitud');
            $table->string('solicitante', 100);
            $table->decimal('monto_solicitado', 10, 2);
            $table->foreignId('proyecto_id')->nullable()->constrained()->nullOnDelete();
            $table->text('detalle');
            $table->string('archivo', 255)->nullable();
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->foreignId('respondido_por')->nullable()->constrained('users')->nullOnDelete();
            $table->text('comentario_respuesta')->nullable();
            $table->timestamp('fecha_respuesta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos_caja_chica');
    }
};
