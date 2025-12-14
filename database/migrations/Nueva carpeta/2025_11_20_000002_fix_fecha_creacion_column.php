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
        Schema::table('gj_doc_documentos', function (Blueprint $table) {
            // Check if the accented column exists and the unaccented one does not
            if (Schema::hasColumn('gj_doc_documentos', 'fecha_creación') && !Schema::hasColumn('gj_doc_documentos', 'fecha_creacion')) {
                $table->renameColumn('fecha_creación', 'fecha_creacion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gj_doc_documentos', function (Blueprint $table) {
            if (Schema::hasColumn('gj_doc_documentos', 'fecha_creacion')) {
                $table->renameColumn('fecha_creacion', 'fecha_creación');
            }
        });
    }
};
