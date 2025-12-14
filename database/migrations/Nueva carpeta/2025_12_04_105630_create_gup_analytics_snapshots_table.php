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
        Schema::create('gup_analytics_snapshots', function (Blueprint $table) {
            $table->id();
            
            // Relación con el ciudadano
            $table->unsignedBigInteger('id_ciudadano');
            
            // Scores de las 5 dimensiones (0-100)
            $table->decimal('score_salud', 5, 2)->default(0);
            $table->decimal('score_vivienda', 5, 2)->default(0);
            $table->decimal('score_educacion', 5, 2)->default(0);
            $table->decimal('score_alimentacion', 5, 2)->default(0);
            $table->decimal('score_empleo', 5, 2)->default(0);
            
            // Índice Global Calculado
            $table->decimal('icv_total', 5, 2)->default(0)->comment('Índice de Calidad de Vida Total');
            
            // Fecha del snapshot (para series de tiempo)
            $table->date('fecha_corte');
            
            $table->timestamps();

            // Índices y Llaves foráneas
            $table->foreign('id_ciudadano')->references('id')->on('gup_ciudadanos')->onDelete('cascade');
            $table->index(['id_ciudadano', 'fecha_corte']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_analytics_snapshots');
    }
};
