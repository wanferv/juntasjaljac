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
        Schema::create('gup_evaluaciones_ia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_proyecto');
            $table->integer('puntaje_viabilidad')->nullable()->comment('Puntaje de 0 a 100');
            $table->text('analisis_viabilidad')->nullable();
            $table->text('impacto_social')->nullable();
            $table->text('analisis_financiero')->nullable();
            $table->string('recomendacion')->nullable()->comment('Alta, Media, Baja');
            $table->integer('tokens_usados')->default(0);
            $table->timestamps();

            $table->foreign('id_proyecto')->references('id')->on('gup_proyectos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_evaluaciones_ia');
    }
};
