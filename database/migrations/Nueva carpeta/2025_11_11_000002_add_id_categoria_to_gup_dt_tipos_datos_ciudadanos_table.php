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
        Schema::table('gup_dt_tipos_datos_ciudadanos', function (Blueprint $table) {
            // Agregar campo de categoría si no existe
            if (!Schema::hasColumn('gup_dt_tipos_datos_ciudadanos', 'id_categoria')) {
                $table->unsignedBigInteger('id_categoria')->nullable()->after('id');
                
                // Agregar foreign key
                $table->foreign('id_categoria')
                      ->references('id')
                      ->on('gup_dt_categorias_datos_ciudadanos')
                      ->onDelete('set null')
                      ->onUpdate('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_dt_tipos_datos_ciudadanos', function (Blueprint $table) {
            if (Schema::hasColumn('gup_dt_tipos_datos_ciudadanos', 'id_categoria')) {
                $table->dropForeign(['id_categoria']);
                $table->dropColumn('id_categoria');
            }
        });
    }
};
