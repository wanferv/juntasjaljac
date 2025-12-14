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
            // Hacemos fecha_creacion nullable ya que Laravel maneja created_at
            $table->date('fecha_creacion')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gj_doc_documentos', function (Blueprint $table) {
            $table->date('fecha_creacion')->nullable(false)->change();
        });
    }
};
