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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lote_id')->nullable()->constrained()->nullOnDelete();
            $table->date('fecha_pago');
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->decimal('monto', 10, 2);
            $table->string('estado', 50)->default('pagado');
            $table->boolean('es_pago_inicial')->default(false);
            $table->boolean('es_reserva')->default(false);
            $table->text('notas')->nullable();
            $table->string('archivo_comprobante', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
