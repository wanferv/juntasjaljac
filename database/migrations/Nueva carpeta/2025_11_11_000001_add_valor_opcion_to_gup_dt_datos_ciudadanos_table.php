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
        Schema::table('gup_dt_datos_ciudadanos', function (Blueprint $table) {
            $table->unsignedBigInteger('valor_opcion')->nullable()->after('id_tipo_dato')->comment('ID de la opción seleccionada de gup_dt_opciones_tipos_datos_ciudadanos');
            
            // Agregar foreign key si existe la tabla de opciones
            $table->foreign('valor_opcion')
                  ->references('id')
                  ->on('gup_dt_opciones_tipos_datos_ciudadanos')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_dt_datos_ciudadanos', function (Blueprint $table) {
            $table->dropForeign(['valor_opcion']);
            $table->dropColumn('valor_opcion');
        });
    }
};
