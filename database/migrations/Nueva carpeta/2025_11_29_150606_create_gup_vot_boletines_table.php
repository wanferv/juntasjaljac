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
        Schema::create('gup_vot_boletines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('votacion_id');
            $table->integer('numero_boletin'); // Numeración secuencial por votación
            $table->string('titulo');
            $table->timestamp('fecha_emision');
            $table->integer('total_votos');
            $table->json('resultados'); // Snapshot de resultados
            $table->string('ruta_pdf', 500); // Ruta del archivo PDF
            $table->string('hash_blockchain', 64)->nullable(); // Hash del bloque blockchain
            $table->unsignedBigInteger('block_index')->nullable(); // Índice del bloque
            $table->timestamps();

            $table->foreign('votacion_id')
                  ->references('id')
                  ->on('gup_vot_votaciones')
                  ->onDelete('cascade');
            
            $table->unique(['votacion_id', 'numero_boletin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gup_vot_boletines');
    }
};
