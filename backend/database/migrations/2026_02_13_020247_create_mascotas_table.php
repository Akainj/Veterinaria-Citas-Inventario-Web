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
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('sexo', ['macho', 'hembra']);
            $table->float('peso');
            $table->string('descripcion');
            $table->date('fecha_nacimiento');
            $table->enum('visibilidad', ['visible', 'invisible', 'removido']);
            $table->foreign('raza_id')->references('id')->on('Razas');
            $table->foreign('cliente_id')->references('id')->on('Clientes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Mascotas');
    }
};
