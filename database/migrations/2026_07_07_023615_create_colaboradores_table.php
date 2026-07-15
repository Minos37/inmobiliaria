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
        Schema::create('colaboradores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('cargo', 100);
            $table->string('celular', 20);
            $table->string('dni', 20);
            $table->decimal('honorarios', 10, 2)->default(0);
            $table->string('fecha_pago', 50);
            $table->enum('tipo_pago', ['recibo_honorarios', 'planilla'])->default('recibo_honorarios');
            $table->foreignId('departamento_id')->nullable()->constrained()->nullOnDelete();
            $table->string('foto', 255)->nullable();
            $table->string('contrato', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colaboradores');
    }
};
