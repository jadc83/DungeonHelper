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
        Schema::create('investigadores', function (Blueprint $table) {
            $table->id();
            // Datos Biográficos
            $table->string('nombre');
            $table->integer('edad');
            $table->string('ocupacion')->nullable();
            $table->string('lugar_residencia')->nullable();
            $table->string('lugar_nacimiento')->nullable();
            
            // Características Principales
            $table->integer('fue');
            $table->integer('des');
            $table->integer('pod');
            $table->integer('con');
            $table->integer('apa');
            $table->integer('edu');
            $table->integer('tam');
            $table->integer('int');
            $table->integer('pv_actuales');
            $table->integer('pv_maximos');
            $table->boolean('herida_grave')->default(false);
            $table->boolean('moribundo')->default(false);
            $table->integer('cordura_actual');
            $table->integer('cordura_inicial');
            $table->integer('cordura_maxima')->default(99);
            $table->boolean('locura_temporal')->default(false);
            $table->boolean('locura_indefinida')->default(false);
            $table->integer('magia_actual');
            $table->integer('magia_maxima');
            $table->integer('suerte');
            $table->float('pos_x')->default(0);
            $table->float('pos_y')->default(0);
            $table->string('color_token'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investigadores');
    }
};
