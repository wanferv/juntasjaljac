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
        Schema::table('gup_sc_solicitudes', function (Blueprint $table) {
            // Agregar columna junta_id con índice (sin clave foránea por compatibilidad de tipos)
            $table->unsignedInteger('junta_id')->nullable()->after('numero_solicitud')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_sc_solicitudes', function (Blueprint $table) {
            $table->dropIndex(['junta_id']);
            $table->dropColumn('junta_id');
        });
    }
};
