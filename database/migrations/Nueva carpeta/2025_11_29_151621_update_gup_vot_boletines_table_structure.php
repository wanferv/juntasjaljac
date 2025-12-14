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
        Schema::table('gup_vot_boletines', function (Blueprint $table) {
            // Renombrar columna archivo_pdf a ruta_pdf si existe
            if (Schema::hasColumn('gup_vot_boletines', 'archivo_pdf')) {
                $table->renameColumn('archivo_pdf', 'ruta_pdf');
            }
            
            // Agregar columnas faltantes si no existen
            if (!Schema::hasColumn('gup_vot_boletines', 'block_index')) {
                $table->unsignedBigInteger('block_index')->nullable()->after('hash_blockchain');
            }
            
            // Modificar tamaño de ruta_pdf si es necesario
            $table->string('ruta_pdf', 500)->change();
            $table->string('hash_blockchain', 64)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_vot_boletines', function (Blueprint $table) {
            if (Schema::hasColumn('gup_vot_boletines', 'ruta_pdf')) {
                $table->renameColumn('ruta_pdf', 'archivo_pdf');
            }
            if (Schema::hasColumn('gup_vot_boletines', 'block_index')) {
                $table->dropColumn('block_index');
            }
        });
    }
};
