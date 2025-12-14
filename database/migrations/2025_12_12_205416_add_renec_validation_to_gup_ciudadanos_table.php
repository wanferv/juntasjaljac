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
        Schema::table('gup_ciudadanos', function (Blueprint $table) {
            // Estado de validación RENEC
            $table->enum('validacion_renec_estado', ['pendiente', 'validado', 'rechazado', 'error'])
                  ->default('pendiente')
                  ->after('observacion')
                  ->comment('Estado de la validación con RENEC');
            
            // Fecha de última validación
            $table->timestamp('validacion_renec_fecha')
                  ->nullable()
                  ->after('validacion_renec_estado')
                  ->comment('Fecha de última validación RENEC');
            
            // Respuesta completa de RENEC (JSON)
            $table->json('validacion_renec_respuesta')
                  ->nullable()
                  ->after('validacion_renec_fecha')
                  ->comment('Respuesta completa de la API RENEC');
            
            // Contador de intentos de validación
            $table->unsignedInteger('validacion_renec_intentos')
                  ->default(0)
                  ->after('validacion_renec_respuesta')
                  ->comment('Número de intentos de validación');
            
            // Porcentaje de coincidencia
            $table->decimal('validacion_renec_coincidencia', 5, 2)
                  ->nullable()
                  ->after('validacion_renec_intentos')
                  ->comment('Porcentaje de coincidencia con RENEC (0-100)');
            
            // Discrepancias encontradas
            $table->json('validacion_renec_discrepancias')
                  ->nullable()
                  ->after('validacion_renec_coincidencia')
                  ->comment('Listado de campos con discrepancias');
            
            // Índice para búsquedas
            $table->index('validacion_renec_estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_ciudadanos', function (Blueprint $table) {
            $table->dropIndex(['validacion_renec_estado']);
            $table->dropColumn([
                'validacion_renec_estado',
                'validacion_renec_fecha',
                'validacion_renec_respuesta',
                'validacion_renec_intentos',
                'validacion_renec_coincidencia',
                'validacion_renec_discrepancias'
            ]);
        });
    }
};
