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
        Schema::create('habilidad_investigador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investigador_id')->constrained('investigadores');
            $table->foreignId('habilidad_id')->constrained('habilidades');
            $table->integer('valor_actual');
            $table->boolean('marcada_para_mejorar')->default(false);
            $table->timestamps();
            $table->unique(['investigador_id', 'habilidad_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilidad_investigador');
    }
};
