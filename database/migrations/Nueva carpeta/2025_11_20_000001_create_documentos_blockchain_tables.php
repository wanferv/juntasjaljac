<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tablas de catálogo
        if (!Schema::hasTable('gj_doc_tipos_documento')) {
            Schema::create('gj_doc_tipos_documento', function (Blueprint $table) {
                $table->integer('id')->autoIncrement();
                $table->string('name', 191);
            });

            DB::table('gj_doc_tipos_documento')->insert([
                ['id' => 1, 'name' => 'Estatuto de conformacion'],
                ['id' => 2, 'name' => 'Acta de reunión'],
                ['id' => 3, 'name' => 'Certificado'],
            ]);
        }

        if (!Schema::hasTable('gj_doc_estados_documentos')) {
            Schema::create('gj_doc_estados_documentos', function (Blueprint $table) {
                $table->integer('id')->autoIncrement();
                $table->string('name', 191);
            });

            DB::table('gj_doc_estados_documentos')->insert([
                ['id' => 1, 'name' => 'Valido'],
                ['id' => 2, 'name' => 'Descontinuado'],
            ]);
        }

        // Tabla principal de documentos
        if (!Schema::hasTable('gj_doc_documentos')) {
            Schema::create('gj_doc_documentos', function (Blueprint $table) {
                $table->integer('id')->autoIncrement();
                $table->string('name', 191)->unique();
                $table->string('anexo_documento', 191);
                $table->string('hash', 255); // Hash del archivo
                $table->integer('id_tipo_documento');
                $table->integer('id_junta');
                $table->integer('version')->default(1);
                $table->date('fecha_creacion');
                $table->unsignedBigInteger('id_user_registro');
                $table->integer('id_estado_documento');
                $table->timestamps(); // created_at, updated_at

                // Foreign Keys
                $table->foreign('id_tipo_documento')->references('id')->on('gj_doc_tipos_documento')->onUpdate('cascade');
                $table->foreign('id_estado_documento')->references('id')->on('gj_doc_estados_documentos')->onUpdate('cascade');
                $table->foreign('id_junta')->references('id')->on('gj_ju_juntas')->onUpdate('cascade');
                $table->foreign('id_user_registro')->references('id')->on('users')->onUpdate('cascade');
            });
        }

        // Tabla para Blockchain Local
        if (!Schema::hasTable('gj_doc_blockchain')) {
            Schema::create('gj_doc_blockchain', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('index');
                $table->timestamp('timestamp');
                $table->json('data'); // Datos del bloque (id_documento, hash_documento, user_id, etc.)
                $table->string('previous_hash', 64);
                $table->string('hash', 64);
                $table->integer('nonce');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gj_doc_blockchain');
        Schema::dropIfExists('gj_doc_documentos');
        Schema::dropIfExists('gj_doc_estados_documentos');
        Schema::dropIfExists('gj_doc_tipos_documento');
    }
};
