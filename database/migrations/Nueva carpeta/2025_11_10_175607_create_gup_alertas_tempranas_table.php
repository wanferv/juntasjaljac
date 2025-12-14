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
        Schema::create('gup_alertas_tempranas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_alerta', 100)->comment('Tipo de alerta: cobertura_salud, pobreza_multidimensional, etc.');
            $table->text('descripcion')->comment('Descripción detallada de la alerta');
            $table->enum('nivel_prioridad', ['alta', 'media', 'baja'])->default('media')->comment('Nivel de prioridad de la alerta');
            $table->enum('estado', ['activa', 'en_proceso', 'resuelta', 'descartada'])->default('activa')->comment('Estado actual de la alerta');
            $table->json('datos_adicionales')->nullable()->comment('Datos extra en formato JSON');
            $table->dateTime('fecha_deteccion')->nullable()->comment('Fecha en que se detectó la alerta');
            $table->dateTime('fecha_resolucion')->nullable()->comment('Fecha en que se resolvió la alerta');
            $table->text('acciones_tomadas')->nullable()->comment('Descripción de las acciones tomadas');
            
            // Relaciones opcionales
            $table->unsignedBigInteger('id_ciudad')->nullable()->comment('Ciudad afectada');
            $table->unsignedBigInteger('id_comunidad')->nullable()->comment('Comunidad afectada');
            $table->unsignedBigInteger('usuario_reporta_id')->nullable()->comment('Usuario que reporta');
            $table->unsignedBigInteger('usuario_resuelve_id')->nullable()->comment('Usuario que resuelve');
            
            $table->timestamps();

            // Índices para mejorar rendimiento
            $table->index('tipo_alerta');
            $table->index('nivel_prioridad');
            $table->index('estado');
            $table->index('fecha_deteccion');
            $table->index(['estado', 'nivel_prioridad']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_alertas_tempranas');
    }
};
