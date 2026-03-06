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
        Schema::create('Servicios', function (Blueprint $table) {
            $table->id('id');
            $table->enum('tipo',['medico','estetico']);
            $table->string('nombre');
            $table->enum('visibilidad',['visible','invisible','iliminado']);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Servicios');
    }
};
