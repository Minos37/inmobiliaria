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
        Schema::create('inventario_oficina', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias_inventario')->cascadeOnDelete();
            $table->string('nombre_bien', 200);
            $table->string('codigo_inventario', 50)->unique()->nullable();
            $table->string('marca', 100)->nullable();
            $table->enum('estado', ['Excelente', 'Bueno', 'Regular', 'Malo', 'En reparación'])->default('Bueno');
            $table->string('ubicacion', 200)->nullable();
            $table->string('responsable', 100)->nullable();
            $table->decimal('valor_compra', 10, 2)->nullable();
            $table->enum('tipo_adquisicion', ['Comprado', 'Alquiler'])->default('Comprado');
            $table->text('foto_base64')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_oficina');
    }
};
